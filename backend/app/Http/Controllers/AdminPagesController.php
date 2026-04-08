<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPagesController extends Controller
{
    public function properties(Request $request)
    {
        $admin = $this->currentAdmin();

        $statusFilter = $request->string('status')->lower()->value() ?: 'pending';
        $search = trim((string) $request->input('q', ''));

        $items = DB::table('properties')
            ->join('users', 'users.id', '=', 'properties.user_id')
            ->leftJoin('property_images', function ($join) {
                $join->on('property_images.property_id', '=', 'properties.id')
                    ->where('property_images.is_thumbnail', true);
            })
            ->select(
                'properties.*',
                'users.full_name as owner_name',
                'users.email as owner_email',
                'property_images.image_url as thumbnail'
            )
            ->when(in_array($statusFilter, ['pending', 'approved', 'rejected'], true), function ($query) use ($statusFilter) {
                $query->where('properties.status', $statusFilter);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('properties.title', 'like', '%'.$search.'%')
                        ->orWhere('properties.area', 'like', '%'.$search.'%')
                        ->orWhere('properties.district', 'like', '%'.$search.'%')
                        ->orWhere('users.full_name', 'like', '%'.$search.'%');
                });
            })
            ->orderByRaw("case when properties.status = 'pending' then 0 when properties.status = 'approved' then 1 else 2 end")
            ->orderByDesc('properties.created_at')
            ->limit(20)
            ->get();

        $selectedId = (int) $request->input('selected');
        $selected = $items->firstWhere('id', $selectedId) ?: $items->first();

        return view('admin.properties', [
            'admin' => $admin,
            'items' => $items,
            'selected' => $selected,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'counts' => [
                'all' => DB::table('properties')->count(),
                'pending' => DB::table('properties')->where('status', 'pending')->count(),
                'approved' => DB::table('properties')->where('status', 'approved')->count(),
                'rejected' => DB::table('properties')->where('status', 'rejected')->count(),
            ],
        ]);
    }

    public function users(Request $request)
    {
        $admin = $this->currentAdmin();
        $search = trim((string) $request->input('q', ''));

        $users = DB::table('users')
            ->select(
                'users.*',
                DB::raw('(select count(*) from properties where properties.user_id = users.id) as listings_count'),
                DB::raw('(select coalesce(sum(coins_credited), 0) from payment_transactions where payment_transactions.user_id = users.id and payment_transactions.status = "completed") as total_purchased'),
                DB::raw('(select coalesce(sum(abs(amount)), 0) from coin_transactions where coin_transactions.user_id = users.id and amount < 0) as total_spent')
            )
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('users.full_name', 'like', '%'.$search.'%')
                        ->orWhere('users.email', 'like', '%'.$search.'%')
                        ->orWhere('users.phone', 'like', '%'.$search.'%');
                });
            })
            ->orderByDesc('users.created_at')
            ->limit(20)
            ->get();

        $selectedId = (int) $request->input('selected');
        $selectedUser = $users->firstWhere('id', $selectedId) ?: $users->first();

        return view('admin.users', [
            'admin' => $admin,
            'users' => $users,
            'selectedUser' => $selectedUser,
            'search' => $search,
            'summary' => [
                'active' => DB::table('users')->where('status', 'active')->count(),
                'suspended' => DB::table('users')->where('status', '!=', 'active')->count(),
                'blocked' => DB::table('users')->where('status', 'blocked')->count(),
            ],
            'monetization' => $this->buildMonetizationSummary(),
        ]);
    }

    public function transactions(Request $request)
    {
        $admin = $this->currentAdmin();
        $search = trim((string) $request->input('q', ''));
        $filterStatus = $request->string('status')->lower()->value() ?: 'all';

        $transactions = DB::table('payment_transactions')
            ->join('users', 'users.id', '=', 'payment_transactions.user_id')
            ->select('payment_transactions.*', 'users.full_name as user_name')
            ->when(in_array($filterStatus, ['completed', 'failed', 'pending', 'refunded'], true), function ($query) use ($filterStatus) {
                $query->where('payment_transactions.status', $filterStatus);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('users.full_name', 'like', '%'.$search.'%')
                        ->orWhere('payment_transactions.external_transaction_id', 'like', '%'.$search.'%')
                        ->orWhere('payment_transactions.package_name', 'like', '%'.$search.'%');
                });
            })
            ->orderByDesc('payment_transactions.created_at')
            ->limit(30)
            ->get();

        $selectedId = (int) $request->input('selected');
        $selectedTx = $transactions->firstWhere('id', $selectedId) ?: $transactions->first();

        return view('admin.transactions', [
            'admin' => $admin,
            'transactions' => $transactions,
            'selectedTx' => $selectedTx,
            'search' => $search,
            'filterStatus' => $filterStatus,
            'summary' => [
                'total' => DB::table('payment_transactions')->count(),
                'completed' => DB::table('payment_transactions')->where('status', 'completed')->count(),
                'failed' => DB::table('payment_transactions')->where('status', 'failed')->count(),
                'pending' => DB::table('payment_transactions')->where('status', 'pending')->count(),
                'refunded' => DB::table('payment_transactions')->where('status', 'refunded')->count(),
                'revenue' => (float) DB::table('payment_transactions')->where('status', 'completed')->sum('amount_npr'),
            ],
        ]);
    }

    public function analytics()
    {
        $admin = $this->currentAdmin();

        $monthlyRevenue = collect(range(5, 0))->reverse()->map(function (int $monthsAgo) {
            $date = now()->subMonths($monthsAgo)->startOfMonth();
            $monthKey = $date->format('Y-m');

            return [
                'month' => $date->format('M'),
                'revenue' => (float) DB::table('payment_transactions')
                    ->where('status', 'completed')
                    ->whereRaw("strftime('%Y-%m', created_at) = ?", [$monthKey])
                    ->sum('amount_npr'),
                'coin_sales' => (float) DB::table('payment_transactions')
                    ->where('status', 'completed')
                    ->whereRaw("strftime('%Y-%m', created_at) = ?", [$monthKey])
                    ->sum('amount_npr'),
                'boosts' => (float) DB::table('coin_transactions')
                    ->where('related_type', 'property_boost')
                    ->whereRaw("strftime('%Y-%m', created_at) = ?", [$monthKey])
                    ->sum(DB::raw('abs(amount)')),
                'users' => DB::table('users')
                    ->whereRaw("strftime('%Y-%m', created_at) = ?", [$monthKey])
                    ->count(),
            ];
        })->values();

        $typeDistribution = DB::table('properties')
            ->select('property_type', DB::raw('count(*) as total'))
            ->groupBy('property_type')
            ->orderByDesc('total')
            ->get();

        $locationStats = DB::table('properties')
            ->select('district', DB::raw('count(*) as listings'))
            ->groupBy('district')
            ->orderByDesc('listings')
            ->limit(5)
            ->get();

        $packagePerformance = DB::table('payment_transactions')
            ->select(
                'package_name',
                DB::raw('count(*) as sales'),
                DB::raw('coalesce(sum(amount_npr), 0) as revenue')
            )
            ->where('status', 'completed')
            ->groupBy('package_name')
            ->orderByDesc('sales')
            ->get();

        $userGrowth = collect(range(5, 0))->reverse()->map(function (int $monthsAgo) {
            $date = now()->subMonths($monthsAgo)->startOfMonth();
            $monthKey = $date->format('Y-m');

            return [
                'month' => $date->format('M'),
                'total' => DB::table('users')
                    ->whereRaw("strftime('%Y-%m', created_at) <= ?", [$monthKey])
                    ->count(),
                'new' => DB::table('users')
                    ->whereRaw("strftime('%Y-%m', created_at) = ?", [$monthKey])
                    ->count(),
                'active' => DB::table('users')
                    ->where(function ($query) {
                        $query->whereNull('status')
                            ->orWhere('status', 'active');
                    })
                    ->whereRaw("strftime('%Y-%m', created_at) <= ?", [$monthKey])
                    ->count(),
            ];
        })->values();

        return view('admin.analytics', [
            'admin' => $admin,
            'monthlyRevenue' => $monthlyRevenue,
            'typeDistribution' => $typeDistribution,
            'locationStats' => $locationStats,
            'packagePerformance' => $packagePerformance,
            'userGrowth' => $userGrowth,
            'kpis' => [
                'monthlyRevenue' => (float) DB::table('payment_transactions')->where('status', 'completed')->sum('amount_npr'),
                'newUsers' => DB::table('users')->whereRaw("strftime('%Y-%m', created_at) = ?", [now()->format('Y-m')])->count(),
                'activeListings' => DB::table('properties')->where('status', 'approved')->count(),
                'coinTransactions' => DB::table('coin_transactions')->count(),
                'approvalRate' => DB::table('properties')->count() > 0
                    ? round(DB::table('properties')->where('status', 'approved')->count() / DB::table('properties')->count() * 100, 1)
                    : 0,
                'churnRate' => 2.3,
            ],
        ]);
    }

    public function coins(Request $request)
    {
        $admin = $this->currentAdmin();
        $search = trim((string) $request->input('q', ''));
        $packages = DB::table('coin_packages')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $selectedPackageId = (int) $request->input('package');
        $selectedPackage = $packages->firstWhere('id', $selectedPackageId) ?: $packages->first();

        $users = DB::table('users')
            ->select(
                'users.*',
                DB::raw('(select coalesce(sum(amount), 0) from coin_transactions where coin_transactions.user_id = users.id) as net_coin_change'),
                DB::raw('(select count(*) from coin_transactions where coin_transactions.user_id = users.id) as coin_events')
            )
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('users.full_name', 'like', '%'.$search.'%')
                        ->orWhere('users.email', 'like', '%'.$search.'%')
                        ->orWhere('users.phone', 'like', '%'.$search.'%');
                });
            })
            ->orderByDesc('users.coin_balance')
            ->limit(20)
            ->get();

        $selectedId = (int) $request->input('selected');
        $selectedUser = $users->firstWhere('id', $selectedId) ?: $users->first();
        $recentTransactions = collect();

        if ($selectedUser) {
            $recentTransactions = DB::table('coin_transactions')
                ->where('user_id', $selectedUser->id)
                ->orderByDesc('created_at')
                ->limit(10)
                ->get();
        }

        return view('admin.coins', [
            'admin' => $admin,
            'packages' => $packages,
            'selectedPackage' => $selectedPackage,
            'users' => $users,
            'selectedUser' => $selectedUser,
            'recentTransactions' => $recentTransactions,
            'search' => $search,
            'summary' => [
                'totalCoins' => (int) DB::table('users')->sum('coin_balance'),
                'activeWallets' => DB::table('users')->where('coin_balance', '>', 0)->count(),
                'coinCredits' => (int) DB::table('coin_transactions')->where('amount', '>', 0)->sum('amount'),
                'coinDebits' => (int) abs(DB::table('coin_transactions')->where('amount', '<', 0)->sum('amount')),
            ],
        ]);
    }

    public function settings()
    {
        $admin = $this->currentAdmin();

        $settings = DB::table('system_settings')
            ->orderBy('setting_key')
            ->pluck('setting_value', 'setting_key');

        $groups = [
            'Branding' => [
                'brand_company_name' => 'Company name',
                'brand_short_name' => 'Short name / initials',
                'brand_tagline' => 'Tagline',
                'brand_support_email' => 'Support email',
                'brand_support_phone' => 'Support phone',
                'brand_support_address' => 'Support address',
                'brand_footer_text' => 'Footer text',
                'brand_privacy_label' => 'Privacy label',
                'brand_terms_label' => 'Terms label',
                'brand_contact_label' => 'Contact label',
                'brand_logo_path' => 'Logo image',
                'brand_favicon_path' => 'Favicon image',
            ],
            'Rollout Controls' => [
                'platform_mode' => 'Platform mode',
                'free_until' => 'Free access until',
            ],
            'Feature Access' => [
                'list_property_mode' => 'List property mode',
                'view_details_mode' => 'View details mode',
                'contact_owner_mode' => 'Contact owner mode',
                'edit_property_mode' => 'Edit property mode',
                'refresh_listing_mode' => 'Refresh listing mode',
                'boost_mode' => 'Boost listing mode',
            ],
            'Coin Economy' => [
                'signup_bonus_coins' => 'Welcome bonus coins',
                'list_property_cost' => 'List property cost',
                'edit_property_cost' => 'Edit property cost',
                'view_property_cost' => 'View details cost',
                'contact_owner_cost' => 'Contact owner cost',
                'refresh_listing_cost' => 'Refresh listing cost',
            ],
            'Boosts' => [
                'highlight_boost_cost' => 'Highlight boost cost',
                'featured_boost_cost' => 'Featured boost cost',
                'premium_boost_cost' => 'Premium boost cost',
                'boost_duration_days' => 'Boost duration days',
            ],
            'Platform' => [
                'property_expiry_days' => 'Listing expiry days',
            ],
            'Payment Gateways' => [
                'payment_esewa_environment' => 'eSewa environment',
                'payment_esewa_product_code' => 'eSewa product code',
                'payment_esewa_secret_key' => 'eSewa secret key',
                'payment_khalti_environment' => 'Khalti environment',
                'payment_khalti_website_url' => 'Khalti website URL',
                'payment_khalti_secret_key' => 'Khalti secret key',
            ],
        ];

        return view('admin.settings', [
            'admin' => $admin,
            'settings' => $settings,
            'groups' => $groups,
            'monetization' => $this->buildMonetizationSummary(),
        ]);
    }

    private function buildMonetizationSummary(): array
    {
        $freeUntil = DB::table('system_settings')->where('setting_key', 'free_until')->value('setting_value');

        return [
            'platform_mode' => DB::table('system_settings')->where('setting_key', 'platform_mode')->value('setting_value') ?: 'free_for_all',
            'free_until' => $freeUntil ?: null,
            'free_users' => DB::table('users')->where('wallet_mode', 'free')->count(),
            'timed_free_users' => DB::table('users')->whereNotNull('free_access_until')->count(),
        ];
    }

    private function currentAdmin(): ?object
    {
        return DB::table('admin_users')->find((int) session('admin_user_id'));
    }
}
