<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoinPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $packages = [
            [
                'slug' => 'starter',
                'name' => 'Starter',
                'coins' => 10,
                'price' => 100,
                'badge' => 'Best for testing',
                'description' => 'Quick top-up for first-time users',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'slug' => 'standard',
                'name' => 'Standard',
                'coins' => 25,
                'price' => 200,
                'badge' => 'Most Popular',
                'description' => 'Balanced choice for active buyers and sellers',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'slug' => 'premium',
                'name' => 'Premium',
                'coins' => 55,
                'price' => 350,
                'badge' => 'Best Value',
                'description' => 'Better savings for power users',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'slug' => 'enterprise',
                'name' => 'Enterprise',
                'coins' => 120,
                'price' => 600,
                'badge' => 'For agents',
                'description' => 'Highest volume package for frequent listings',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($packages as $package) {
            DB::table('coin_packages')->updateOrInsert(
                ['slug' => $package['slug']],
                array_merge($package, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }
    }
}
