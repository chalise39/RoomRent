<?php

namespace App\Http\Controllers;

use App\Services\MarketplaceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct(private readonly MarketplaceService $marketplace)
    {
    }

    public function __invoke(Request $request)
    {
        $userId = (int) $request->session()->get('user_id');
        $user = DB::table('users')->find($userId);

        $walletSummary = [
            'coinBalance' => $user?->coin_balance ?? 0,
            'totalSpent' => (int) DB::table('coin_transactions')
                ->where('user_id', $user?->id)
                ->where('amount', '<', 0)
                ->sum('amount') * -1,
            'totalPurchased' => (int) DB::table('payment_transactions')
                ->where('user_id', $user?->id)
                ->where('status', 'completed')
                ->sum('coins_credited'),
            'savedProperties' => DB::table('favorites')->where('user_id', $user?->id)->count(),
        ];

        $myProperties = DB::table('properties')
            ->leftJoin('property_images', function ($join) {
                $join->on('property_images.property_id', '=', 'properties.id')
                    ->where('property_images.is_thumbnail', true);
            })
            ->select('properties.*', 'property_images.image_url as thumbnail')
            ->where('user_id', $user?->id)
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $totalPropertyViews = (int) $myProperties->sum('view_count');

        $recentTransactions = DB::table('coin_transactions')
            ->where('user_id', $user?->id)
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $notifications = DB::table('notifications')
            ->where('user_id', $user?->id)
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        $favorites = DB::table('favorites')
            ->join('properties', 'properties.id', '=', 'favorites.property_id')
            ->leftJoin('property_images', function ($join) {
                $join->on('property_images.property_id', '=', 'properties.id')
                    ->where('property_images.is_thumbnail', true);
            })
            ->select(
                'properties.id',
                'properties.title',
                'properties.area',
                'properties.district',
                'properties.price',
                'property_images.image_url as thumbnail'
            )
            ->where('favorites.user_id', $user?->id)
            ->orderByDesc('favorites.created_at')
            ->limit(4)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'walletSummary' => $walletSummary,
            'myProperties' => $myProperties,
            'recentTransactions' => $recentTransactions,
            'notifications' => $notifications,
            'favorites' => $favorites,
            'totalPropertyViews' => $totalPropertyViews,
            'monetization' => $this->marketplace->monetizationSnapshot($user?->id),
            'costs' => [
                'list' => $this->marketplace->getFeatureCharge('list_property', (int) $this->marketplace->getSetting('list_property_cost', 5), $user?->id),
                'view' => $this->marketplace->getFeatureCharge('view_details', (int) $this->marketplace->getSetting('view_property_cost', 2), $user?->id),
                'contact' => $this->marketplace->getFeatureCharge('contact_owner', (int) $this->marketplace->getSetting('contact_owner_cost', 3), $user?->id),
            ],
        ]);
    }
}
