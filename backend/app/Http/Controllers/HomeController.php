<?php

namespace App\Http\Controllers;

use App\Services\MarketplaceService;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct(private readonly MarketplaceService $marketplace)
    {
    }

    public function __invoke()
    {
        $stats = [
            'activeListings' => DB::table('properties')->where('status', 'approved')->count(),
            'activeUsers' => DB::table('users')->where('status', 'active')->count(),
            'coinsSold' => (int) DB::table('payment_transactions')->sum('coins_credited'),
            'monthlyRevenue' => (float) DB::table('payment_transactions')->where('status', 'completed')->sum('amount_npr'),
        ];

        $featuredProperties = DB::table('properties')
            ->leftJoin('property_images', function ($join) {
                $join->on('property_images.property_id', '=', 'properties.id')
                    ->where('property_images.is_thumbnail', true);
            })
            ->select(
                'properties.id',
                'properties.title',
                'properties.property_type',
                'properties.district',
                'properties.area',
                'properties.price',
                'properties.bedrooms',
                'properties.bathrooms',
                'property_images.image_url as thumbnail'
            )
            ->where('properties.status', 'approved')
            ->orderByDesc('properties.created_at')
            ->limit(6)
            ->get();

        return view('home', [
            'stats' => $stats,
            'featuredProperties' => $featuredProperties,
            'packages' => $this->marketplace->getPackages(),
        ]);
    }
}
