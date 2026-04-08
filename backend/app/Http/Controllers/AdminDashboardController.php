<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $adminId = (int) $request->session()->get('admin_user_id');
        $admin = DB::table('admin_users')->find($adminId);

        $metrics = [
            'pendingListings' => DB::table('properties')->where('status', 'pending')->count(),
            'approvedListings' => DB::table('properties')->where('status', 'approved')->count(),
            'completedPayments' => DB::table('payment_transactions')->where('status', 'completed')->count(),
            'revenue' => (float) DB::table('payment_transactions')->where('status', 'completed')->sum('amount_npr'),
        ];

        $pendingProperties = DB::table('properties')
            ->join('users', 'users.id', '=', 'properties.user_id')
            ->select('properties.*', 'users.full_name as owner_name')
            ->where('properties.status', 'pending')
            ->orderBy('properties.created_at')
            ->limit(6)
            ->get();

        $recentPayments = DB::table('payment_transactions')
            ->join('users', 'users.id', '=', 'payment_transactions.user_id')
            ->select('payment_transactions.*', 'users.full_name as user_name')
            ->orderByDesc('payment_transactions.created_at')
            ->limit(6)
            ->get();

        $recentCompletedPayments = DB::table('payment_transactions')
            ->where('status', 'completed')
            ->orderBy('created_at')
            ->get(['amount_npr', 'coins_credited', 'created_at']);

        $revenueSeries = collect(range(6, 0))->reverse()->map(function (int $daysAgo) use ($recentCompletedPayments) {
            $date = now()->subDays($daysAgo)->startOfDay();
            $matching = $recentCompletedPayments->filter(fn ($payment) => substr((string) $payment->created_at, 0, 10) === $date->toDateString());

            return [
                'label' => $date->format('M j'),
                'revenue' => (float) $matching->sum('amount_npr'),
                'coins' => (int) $matching->sum('coins_credited'),
            ];
        })->values();

        $hourLabels = ['8AM', '9AM', '10AM', '11AM', '12PM', '1PM', '2PM'];
        $activitySeries = collect($hourLabels)->map(function (string $label, int $index) {
            $hour = 8 + $index;

            $listings = DB::table('properties')->whereRaw('strftime("%H", created_at) = ?', [str_pad((string) $hour, 2, '0', STR_PAD_LEFT)])->count();
            $views = DB::table('property_unlocks')->where('unlock_type', 'details')->whereRaw('strftime("%H", created_at) = ?', [str_pad((string) $hour, 2, '0', STR_PAD_LEFT)])->count();
            $purchases = DB::table('payment_transactions')->where('status', 'completed')->whereRaw('strftime("%H", created_at) = ?', [str_pad((string) $hour, 2, '0', STR_PAD_LEFT)])->count();

            return [
                'label' => $label,
                'listings' => $listings,
                'views' => $views,
                'purchases' => $purchases,
                'max' => max($listings, $views, $purchases, 1),
            ];
        });

        $pendingActions = collect([
            [
                'label' => 'Properties Pending Approval',
                'count' => $metrics['pendingListings'],
                'tone' => 'warning',
                'path' => route('admin.dashboard'),
            ],
            [
                'label' => 'Failed Payments',
                'count' => DB::table('payment_transactions')->where('status', 'failed')->count(),
                'tone' => 'danger',
                'path' => route('admin.dashboard'),
            ],
            [
                'label' => 'Rejected Listings',
                'count' => DB::table('properties')->where('status', 'rejected')->count(),
                'tone' => 'neutral',
                'path' => route('admin.dashboard'),
            ],
            [
                'label' => 'Unverified Users',
                'count' => DB::table('users')->whereNull('email_verified_at')->count(),
                'tone' => 'info',
                'path' => route('admin.dashboard'),
            ],
        ]);

        $recentActivity = $this->buildRecentActivity();
        $settings = DB::table('system_settings')->orderBy('setting_key')->get();
        $paymentSettings = [
            'esewa_environment' => DB::table('system_settings')->where('setting_key', 'payment_esewa_environment')->value('setting_value') ?: config('payments.esewa.environment'),
            'esewa_product_code' => DB::table('system_settings')->where('setting_key', 'payment_esewa_product_code')->value('setting_value') ?: config('payments.esewa.product_code'),
            'khalti_environment' => DB::table('system_settings')->where('setting_key', 'payment_khalti_environment')->value('setting_value') ?: config('payments.khalti.environment'),
            'khalti_website_url' => DB::table('system_settings')->where('setting_key', 'payment_khalti_website_url')->value('setting_value') ?: config('payments.khalti.website_url'),
            'khalti_secret_configured' => (bool) (DB::table('system_settings')->where('setting_key', 'payment_khalti_secret_key')->value('setting_value') ?: config('payments.khalti.secret_key')),
        ];
        $monetizationSettings = [
            'platform_mode' => DB::table('system_settings')->where('setting_key', 'platform_mode')->value('setting_value') ?: 'free_for_all',
            'free_until' => DB::table('system_settings')->where('setting_key', 'free_until')->value('setting_value') ?: null,
            'paid_features' => DB::table('system_settings')
                ->whereIn('setting_key', ['list_property_mode', 'view_details_mode', 'contact_owner_mode', 'edit_property_mode', 'refresh_listing_mode', 'boost_mode'])
                ->where('setting_value', 'paid')
                ->count(),
            'free_users' => DB::table('users')->where('wallet_mode', 'free')->count(),
        ];
        $users = DB::table('users')->orderBy('id')->limit(8)->get();

        return view('admin.dashboard', compact(
            'admin',
            'metrics',
            'pendingProperties',
            'recentPayments',
            'settings',
            'users',
            'pendingActions',
            'recentActivity',
            'revenueSeries',
            'activitySeries',
            'paymentSettings',
            'monetizationSettings'
        ));
    }

    private function buildRecentActivity(): Collection
    {
        $propertyActivity = DB::table('properties')
            ->join('users', 'users.id', '=', 'properties.user_id')
            ->select(
                'properties.created_at',
                'properties.title',
                'users.full_name as actor_name',
                DB::raw("'property' as activity_type")
            )
            ->orderByDesc('properties.created_at')
            ->limit(3)
            ->get()
            ->map(fn ($item) => [
                'type' => 'property',
                'message' => "New property submitted - {$item->title}",
                'time' => $this->diffForHumans($item->created_at),
                'tone' => 'info',
                'sort_key' => $item->created_at,
            ]);

        $paymentActivity = DB::table('payment_transactions')
            ->join('users', 'users.id', '=', 'payment_transactions.user_id')
            ->select(
                'payment_transactions.created_at',
                'payment_transactions.package_name',
                'users.full_name as actor_name',
                DB::raw("'payment' as activity_type")
            )
            ->where('payment_transactions.status', 'completed')
            ->orderByDesc('payment_transactions.created_at')
            ->limit(3)
            ->get()
            ->map(fn ($item) => [
                'type' => 'payment',
                'message' => "{$item->actor_name} purchased {$item->package_name}",
                'time' => $this->diffForHumans($item->created_at),
                'tone' => 'success',
                'sort_key' => $item->created_at,
            ]);

        $userActivity = DB::table('users')
            ->select('created_at', 'full_name')
            ->orderByDesc('created_at')
            ->limit(2)
            ->get()
            ->map(fn ($item) => [
                'type' => 'user',
                'message' => "New user registered - {$item->full_name}",
                'time' => $this->diffForHumans($item->created_at),
                'tone' => 'violet',
                'sort_key' => $item->created_at,
            ]);

        return $propertyActivity
            ->concat($paymentActivity)
            ->concat($userActivity)
            ->sortByDesc('sort_key')
            ->take(6)
            ->values();
    }

    private function diffForHumans(string $timestamp): string
    {
        return now()->parse($timestamp)->diffForHumans(short: true);
    }
}
