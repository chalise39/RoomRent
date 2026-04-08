<?php

namespace App\Http\Controllers;

use App\Services\MarketplaceService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function __construct(private readonly MarketplaceService $marketplace)
    {
    }

    public function approve(Request $request, int $property)
    {
        $adminId = (int) $request->session()->get('admin_user_id');
        $listing = DB::table('properties')->find($property);
        abort_if(! $listing, 404);

        DB::table('properties')->where('id', $property)->update([
            'status' => 'approved',
            'approved_by' => $adminId,
            'approved_at' => now(),
            'approval_notes' => $request->input('approval_notes'),
            'updated_at' => now(),
        ]);

        $this->marketplace->notifyUser($listing->user_id, 'listing', 'Property approved', "Your listing \"{$listing->title}\" is now live.", 'property', $property);

        return back()->with('success', 'Property approved.');
    }

    public function reject(Request $request, int $property)
    {
        $validated = $request->validate([
            'approval_notes' => ['required', 'string', 'max:1000'],
        ]);

        $adminId = (int) $request->session()->get('admin_user_id');
        $listing = DB::table('properties')->find($property);
        abort_if(! $listing, 404);

        DB::table('properties')->where('id', $property)->update([
            'status' => 'rejected',
            'approved_by' => $adminId,
            'approval_notes' => $validated['approval_notes'],
            'updated_at' => now(),
        ]);

        $this->marketplace->notifyUser($listing->user_id, 'listing', 'Property rejected', $validated['approval_notes'], 'property', $property);

        return back()->with('success', 'Property rejected.');
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'branding_logo_upload' => ['nullable', 'image', 'max:4096'],
            'branding_favicon_upload' => ['nullable', 'image', 'max:2048'],
        ]);

        $adminId = (int) $request->session()->get('admin_user_id');
        $settings = $request->input('settings', []);

        $this->storeBrandAsset($request->file('branding_logo_upload'), 'brand_logo_path', $adminId);
        $this->storeBrandAsset($request->file('branding_favicon_upload'), 'brand_favicon_path', $adminId);

        foreach ($settings as $key => $value) {
            if (str_contains($key, 'secret_key') && trim((string) $value) === '') {
                continue;
            }

            DB::table('system_settings')->updateOrInsert(
                ['setting_key' => $key],
                ['setting_value' => (string) $value, 'updated_by' => $adminId, 'updated_at' => now(), 'created_at' => now()]
            );
        }

        return back()->with('success', 'Settings updated successfully.');
    }

    public function adjustCoins(Request $request, int $user)
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'not_in:0'],
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $adminId = (int) $request->session()->get('admin_user_id');

        if ($validated['amount'] > 0) {
            $this->marketplace->addCoins($user, $validated['amount'], 'admin_adjustment', $validated['reason'], 'manual_adjustment', null, $adminId);
        } else {
            $this->marketplace->spendCoins($user, abs($validated['amount']), 'admin_adjustment', $validated['reason'], 'manual_adjustment', null, $adminId);
        }

        $this->marketplace->notifyUser($user, 'wallet', 'Wallet adjusted by admin', $validated['reason']);

        return back()->with('success', 'Wallet adjusted successfully.');
    }

    public function updateUserAccess(Request $request, int $user)
    {
        $validated = $request->validate([
            'wallet_mode' => ['required', Rule::in(['platform', 'free', 'paid'])],
            'free_access_until' => ['nullable', 'date'],
        ]);

        DB::table('users')->where('id', $user)->update([
            'wallet_mode' => $validated['wallet_mode'],
            'free_access_until' => $validated['free_access_until'] ?: null,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'User access updated successfully.');
    }

    public function storeCoinPackage(Request $request)
    {
        $data = $this->validateCoinPackage($request);

        DB::table('coin_packages')->insert([
            'slug' => $data['slug'],
            'name' => $data['name'],
            'coins' => $data['coins'],
            'price' => $data['price'],
            'badge' => $data['badge'] ?: null,
            'description' => $data['description'] ?: null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.coins.index')->with('success', 'Coin package created successfully.');
    }

    public function updateCoinPackage(Request $request, int $package)
    {
        $record = DB::table('coin_packages')->find($package);
        abort_if(! $record, 404);

        $data = $this->validateCoinPackage($request, $package);

        DB::table('coin_packages')->where('id', $package)->update([
            'slug' => $data['slug'],
            'name' => $data['name'],
            'coins' => $data['coins'],
            'price' => $data['price'],
            'badge' => $data['badge'] ?: null,
            'description' => $data['description'] ?: null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', false),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.coins.index', ['package' => $package])->with('success', 'Coin package updated successfully.');
    }

    public function toggleCoinPackageStatus(int $package)
    {
        $record = DB::table('coin_packages')->find($package);
        abort_if(! $record, 404);

        DB::table('coin_packages')->where('id', $package)->update([
            'is_active' => ! (bool) $record->is_active,
            'updated_at' => now(),
        ]);

        $message = $record->is_active ? 'Coin package deactivated.' : 'Coin package activated.';

        return redirect()->route('admin.coins.index', ['package' => $package])->with('success', $message);
    }

    private function validateCoinPackage(Request $request, ?int $packageId = null): array
    {
        return $request->validate([
            'slug' => [
                'required',
                'string',
                'max:100',
                Rule::unique('coin_packages', 'slug')->ignore($packageId),
            ],
            'name' => ['required', 'string', 'max:150'],
            'coins' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'integer', 'min:1'],
            'badge' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function storeBrandAsset(?UploadedFile $file, string $settingKey, int $adminId): void
    {
        if (! $file instanceof UploadedFile) {
            return;
        }

        $path = $file->store('branding', 'public');

        DB::table('system_settings')->updateOrInsert(
            ['setting_key' => $settingKey],
            [
                'setting_value' => $path,
                'updated_by' => $adminId,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}
