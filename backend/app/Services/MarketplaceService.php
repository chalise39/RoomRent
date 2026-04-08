<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class MarketplaceService
{
    private const FEATURE_SETTING_KEYS = [
        'list_property' => 'list_property_mode',
        'view_details' => 'view_details_mode',
        'contact_owner' => 'contact_owner_mode',
        'edit_property' => 'edit_property_mode',
        'refresh_listing' => 'refresh_listing_mode',
        'boost_listing' => 'boost_mode',
    ];

    public function getSetting(string $key, mixed $default = null): mixed
    {
        $value = DB::table('system_settings')->where('setting_key', $key)->value('setting_value');

        return $value ?? $default;
    }

    public function getPackages(): array
    {
        if (Schema::hasTable('coin_packages')) {
            $packages = DB::table('coin_packages')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($packages->isNotEmpty()) {
                return $packages->mapWithKeys(function (object $package): array {
                    return [
                        $package->slug => [
                            'slug' => $package->slug,
                            'name' => $package->name,
                            'coins' => (int) $package->coins,
                            'price' => (int) $package->price,
                            'badge' => $package->badge,
                            'description' => $package->description,
                            'sort_order' => (int) $package->sort_order,
                            'is_active' => (bool) $package->is_active,
                        ],
                    ];
                })->all();
            }
        }

        return config('marketplace.coin_packages', []);
    }

    public function getGateways(): array
    {
        return config('marketplace.payment_gateways', []);
    }

    public function availabilityStatuses(): array
    {
        return [
            'available' => 'Available',
            'reserved' => 'Reserved',
            'booked' => 'Booked',
            'sold' => 'Sold',
            'rented' => 'Rented',
            'inactive' => 'Inactive',
        ];
    }

    public function propertyIsAvailable(object $property): bool
    {
        if (($property->status ?? null) !== 'approved') {
            return false;
        }

        return ($property->availability_status ?? 'available') === 'available';
    }

    public function propertyAvailabilityMessage(object $property): string
    {
        return match ($property->availability_status ?? 'available') {
            'reserved' => 'This property is currently reserved.',
            'booked' => 'This property is already booked.',
            'sold' => 'This property has already been sold.',
            'rented' => 'This property has already been rented.',
            'inactive' => 'This property is currently inactive.',
            default => 'This property is available.',
        };
    }

    public function addCoins(
        int $userId,
        int $amount,
        string $type,
        string $description,
        ?string $relatedType = null,
        ?int $relatedId = null,
        ?int $createdBy = null
    ): array {
        return DB::transaction(function () use ($userId, $amount, $type, $description, $relatedType, $relatedId, $createdBy) {
            $user = DB::table('users')->lockForUpdate()->find($userId);

            if (! $user) {
                throw new RuntimeException('User not found.');
            }

            $before = (int) $user->coin_balance;
            $after = $before + $amount;

            DB::table('users')->where('id', $userId)->update([
                'coin_balance' => $after,
                'updated_at' => now(),
            ]);

            DB::table('coin_transactions')->insert([
                'user_id' => $userId,
                'amount' => $amount,
                'type' => $type,
                'balance_before' => $before,
                'balance_after' => $after,
                'related_type' => $relatedType,
                'related_id' => $relatedId,
                'description' => $description,
                'created_by' => $createdBy,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return ['before' => $before, 'after' => $after];
        });
    }

    public function spendCoins(
        int $userId,
        int $amount,
        string $type,
        string $description,
        ?string $relatedType = null,
        ?int $relatedId = null,
        ?int $createdBy = null
    ): array {
        return DB::transaction(function () use ($userId, $amount, $type, $description, $relatedType, $relatedId, $createdBy) {
            $user = DB::table('users')->lockForUpdate()->find($userId);

            if (! $user) {
                throw new RuntimeException('User not found.');
            }

            $before = (int) $user->coin_balance;

            if ($before < $amount) {
                throw new RuntimeException("You need {$amount} coins for this action.");
            }

            $after = $before - $amount;

            DB::table('users')->where('id', $userId)->update([
                'coin_balance' => $after,
                'updated_at' => now(),
            ]);

            DB::table('coin_transactions')->insert([
                'user_id' => $userId,
                'amount' => -$amount,
                'type' => $type,
                'balance_before' => $before,
                'balance_after' => $after,
                'related_type' => $relatedType,
                'related_id' => $relatedId,
                'description' => $description,
                'created_by' => $createdBy,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return ['before' => $before, 'after' => $after];
        });
    }

    public function notifyUser(int $userId, string $type, string $title, string $body, ?string $relatedType = null, ?int $relatedId = null): void
    {
        DB::table('notifications')->insert([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'related_type' => $relatedType,
            'related_id' => $relatedId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function createOtp(int $userId, string $channel = 'email'): string
    {
        $otp = (string) random_int(100000, 999999);

        DB::table('otp_verifications')->insert([
            'user_id' => $userId,
            'otp_code' => $otp,
            'channel' => $channel,
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $otp;
    }

    public function shouldExposeOtpForDebug(): bool
    {
        return app()->environment(['local', 'testing']);
    }

    public function completeOtpVerification(int $userId, string $otp): array
    {
        $result = DB::transaction(function () use ($userId, $otp) {
            $user = DB::table('users')->lockForUpdate()->find($userId);

            if (! $user) {
                throw new RuntimeException('User not found.');
            }

            if ($user->email_verified_at && $user->phone_verified_at) {
                throw new RuntimeException('This account is already verified.');
            }

            $record = DB::table('otp_verifications')
                ->where('user_id', $userId)
                ->where('otp_code', $otp)
                ->whereNull('verified_at')
                ->lockForUpdate()
                ->latest('id')
                ->first();

            if (! $record || now()->greaterThan(Carbon::parse($record->expires_at))) {
                throw new RuntimeException('OTP is invalid or expired.');
            }

            $now = now();

            DB::table('otp_verifications')->where('id', $record->id)->update([
                'verified_at' => $now,
                'updated_at' => $now,
            ]);

            $bonus = 0;
            $balanceAfter = (int) $user->coin_balance;
            $userUpdates = [
                'email_verified_at' => $user->email_verified_at ?: $now,
                'phone_verified_at' => $user->phone_verified_at ?: $now,
                'updated_at' => $now,
            ];

            if (! $user->welcome_bonus_awarded_at) {
                $bonus = max(0, (int) $this->getSetting('signup_bonus_coins', 5));
                $userUpdates['welcome_bonus_awarded_at'] = $now;
            }

            if ($bonus > 0) {
                $balanceAfter += $bonus;
                $userUpdates['coin_balance'] = $balanceAfter;
            }

            DB::table('users')->where('id', $userId)->update($userUpdates);

            if ($bonus > 0) {
                DB::table('coin_transactions')->insert([
                    'user_id' => $userId,
                    'amount' => $bonus,
                    'type' => 'bonus',
                    'balance_before' => (int) $user->coin_balance,
                    'balance_after' => $balanceAfter,
                    'related_type' => 'signup_bonus',
                    'related_id' => null,
                    'description' => 'Welcome bonus credited',
                    'created_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            return [
                'user' => DB::table('users')->find($userId),
                'bonus_awarded' => $bonus > 0,
                'bonus' => $bonus,
            ];
        });

        if ($result['bonus_awarded']) {
            $this->notifyUser(
                $userId,
                'wallet',
                'Welcome coins added',
                "You received {$result['bonus']} welcome coins."
            );
        }

        return $result;
    }

    public function latestOtp(int $userId): ?object
    {
        return DB::table('otp_verifications')
            ->where('user_id', $userId)
            ->latest('id')
            ->first();
    }

    public function getPlatformMode(): string
    {
        $mode = strtolower((string) $this->getSetting('platform_mode', 'free_for_all'));

        return in_array($mode, ['free_for_all', 'hybrid', 'coin_only'], true)
            ? $mode
            : 'free_for_all';
    }

    public function getFreeUntil(): ?Carbon
    {
        $value = trim((string) $this->getSetting('free_until', ''));

        if ($value === '') {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }

    public function getFeatureMode(string $feature): string
    {
        $settingKey = self::FEATURE_SETTING_KEYS[$feature] ?? null;

        if (! $settingKey) {
            return 'paid';
        }

        $mode = strtolower((string) $this->getSetting($settingKey, 'paid'));

        return in_array($mode, ['free', 'paid'], true) ? $mode : 'paid';
    }

    public function shouldChargeFeature(string $feature, int|object|null $user = null): bool
    {
        $resolvedUser = $this->resolveUser($user);

        if ($this->userHasFreeAccess($resolvedUser)) {
            return false;
        }

        $freeUntil = $this->getFreeUntil();
        if ($freeUntil && now()->lessThanOrEqualTo($freeUntil)) {
            return false;
        }

        return match ($this->getPlatformMode()) {
            'free_for_all' => false,
            'coin_only' => true,
            default => $this->getFeatureMode($feature) === 'paid',
        };
    }

    public function getFeatureCharge(string $feature, int $defaultCost, int|object|null $user = null): int
    {
        return $this->shouldChargeFeature($feature, $user) ? max(0, $defaultCost) : 0;
    }

    public function monetizationLabel(string $feature, int $defaultCost, int|object|null $user = null): string
    {
        $cost = $this->getFeatureCharge($feature, $defaultCost, $user);

        return $cost > 0 ? $cost.' coins' : 'Free';
    }

    public function monetizationSnapshot(int|object|null $user = null): array
    {
        $resolvedUser = $this->resolveUser($user);
        $freeUntil = $this->getFreeUntil();

        return [
            'platform_mode' => $this->getPlatformMode(),
            'free_until' => $freeUntil?->toDateTimeString(),
            'user_override' => $resolvedUser ? [
                'wallet_mode' => $resolvedUser->wallet_mode ?? 'platform',
                'free_access_until' => $resolvedUser->free_access_until ?? null,
                'is_override_free' => $this->userHasFreeAccess($resolvedUser),
            ] : null,
            'features' => collect(self::FEATURE_SETTING_KEYS)->mapWithKeys(function (string $settingKey, string $feature) use ($resolvedUser) {
                return [
                    $feature => [
                        'mode' => $this->getFeatureMode($feature),
                        'charges_coins' => $this->shouldChargeFeature($feature, $resolvedUser),
                    ],
                ];
            })->all(),
        ];
    }

    public function getBranding(): array
    {
        $companyName = (string) $this->getSetting('brand_company_name', 'RealEstate Nepal');
        $shortName = (string) $this->getSetting('brand_short_name', 'RE');
        $tagline = (string) $this->getSetting('brand_tagline', 'Coin-Based Marketplace');
        $logoPath = (string) $this->getSetting('brand_logo_path', '');
        $faviconPath = (string) $this->getSetting('brand_favicon_path', '');

        return [
            'company_name' => $companyName,
            'short_name' => $shortName !== '' ? $shortName : mb_substr($companyName, 0, 2),
            'tagline' => $tagline,
            'support_email' => (string) $this->getSetting('brand_support_email', 'admin@realestate.np'),
            'support_phone' => (string) $this->getSetting('brand_support_phone', '+977-9800000000'),
            'support_address' => (string) $this->getSetting('brand_support_address', 'Kathmandu, Nepal'),
            'footer_text' => (string) $this->getSetting('brand_footer_text', "Nepal's first coin-based real estate marketplace. Pay per use, no subscriptions."),
            'privacy_label' => (string) $this->getSetting('brand_privacy_label', 'Privacy Policy'),
            'terms_label' => (string) $this->getSetting('brand_terms_label', 'Terms of Service'),
            'contact_label' => (string) $this->getSetting('brand_contact_label', 'Contact Us'),
            'logo_path' => $logoPath,
            'favicon_path' => $faviconPath,
            'logo_url' => $this->resolveBrandAssetUrl($logoPath),
            'favicon_url' => $this->resolveBrandAssetUrl($faviconPath),
        ];
    }

    private function userHasFreeAccess(?object $user): bool
    {
        if (! $user) {
            return false;
        }

        if (($user->wallet_mode ?? 'platform') === 'free') {
            return true;
        }

        if (! empty($user->free_access_until)) {
            try {
                return now()->lessThanOrEqualTo(Carbon::parse((string) $user->free_access_until));
            } catch (\Throwable) {
                return false;
            }
        }

        return false;
    }

    private function resolveUser(int|object|null $user): ?object
    {
        if (is_object($user)) {
            return $user;
        }

        if (is_int($user) && $user > 0) {
            return DB::table('users')->find($user);
        }

        return null;
    }

    private function resolveBrandAssetUrl(?string $path): ?string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return '/storage/'.$path;
    }
}
