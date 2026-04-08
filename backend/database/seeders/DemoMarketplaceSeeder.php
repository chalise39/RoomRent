<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoMarketplaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $primaryUserId = DB::table('users')->insertGetId([
            'full_name' => 'Sita Sharma',
            'email' => 'sita@example.com',
            'phone' => '9812345678',
            'email_verified_at' => $now,
            'phone_verified_at' => $now,
            'password' => Hash::make('password'),
            'status' => 'active',
            'coin_balance' => 18,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $buyerId = DB::table('users')->insertGetId([
            'full_name' => 'Ramesh Adhikari',
            'email' => 'ramesh@example.com',
            'phone' => '9801234567',
            'email_verified_at' => $now,
            'phone_verified_at' => $now,
            'password' => Hash::make('password'),
            'status' => 'active',
            'coin_balance' => 8,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $adminId = DB::table('admin_users')->insertGetId([
            'full_name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $approvedOne = DB::table('properties')->insertGetId([
            'user_id' => $primaryUserId,
            'title' => '2BHK Apartment in Baneshwor',
            'description' => 'Bright apartment with parking, lift access, and strong rental demand.',
            'property_type' => 'apartment',
            'province' => 'Bagmati',
            'district' => 'Kathmandu',
            'area' => 'Baneshwor',
            'exact_address' => 'Near Baneshwor Chowk',
            'bedrooms' => 2,
            'bathrooms' => 2,
            'area_value' => 1200,
            'area_unit' => 'sqft',
            'price' => 7500000,
            'is_negotiable' => true,
            'contact_name' => 'Sita Sharma',
            'contact_phone' => '9812345678',
            'contact_email' => 'sita@example.com',
            'status' => 'approved',
            'availability_status' => 'available',
            'available_from' => $now->copy()->subDays(5),
            'available_until' => $now->copy()->addDays(45),
            'availability_confirmed_at' => $now,
            'approved_by' => $adminId,
            'approved_at' => $now,
            'expires_at' => now()->addDays(90),
            'created_at' => now()->subDays(5),
            'updated_at' => $now,
        ]);

        $approvedTwo = DB::table('properties')->insertGetId([
            'user_id' => $primaryUserId,
            'title' => 'Commercial Land in Butwal',
            'description' => 'Road-touch land ideal for warehouse, retail, or mixed-use development.',
            'property_type' => 'land',
            'province' => 'Lumbini',
            'district' => 'Rupandehi',
            'area' => 'Butwal',
            'price' => 12500000,
            'is_negotiable' => false,
            'contact_name' => 'Sita Sharma',
            'contact_phone' => '9812345678',
            'contact_email' => 'sita@example.com',
            'status' => 'approved',
            'availability_status' => 'reserved',
            'available_from' => $now->copy()->subDays(3),
            'available_until' => $now->copy()->addDays(15),
            'availability_confirmed_at' => $now,
            'approved_by' => $adminId,
            'approved_at' => $now,
            'expires_at' => now()->addDays(90),
            'created_at' => now()->subDays(3),
            'updated_at' => $now,
        ]);

        DB::table('properties')->insert([
            'user_id' => $primaryUserId,
            'title' => '3BHK House in Pokhara',
            'description' => 'Family house with mountain-facing terrace and car parking.',
            'property_type' => 'house',
            'province' => 'Gandaki',
            'district' => 'Kaski',
            'area' => 'Pokhara',
            'price' => 9800000,
            'is_negotiable' => true,
            'contact_name' => 'Sita Sharma',
            'contact_phone' => '9812345678',
            'contact_email' => 'sita@example.com',
            'status' => 'pending',
            'availability_status' => 'available',
            'availability_confirmed_at' => $now,
            'expires_at' => now()->addDays(90),
            'created_at' => now()->subDay(),
            'updated_at' => $now,
        ]);

        DB::table('property_images')->insert([
            [
                'property_id' => $approvedOne,
                'image_url' => 'https://images.unsplash.com/photo-1560185007-cde436f6a4d0?auto=format&fit=crop&w=1200&q=80',
                'sort_order' => 1,
                'is_thumbnail' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'property_id' => $approvedTwo,
                'image_url' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=80',
                'sort_order' => 1,
                'is_thumbnail' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('payment_transactions')->insert([
            [
                'user_id' => $primaryUserId,
                'gateway' => 'esewa',
                'external_transaction_id' => 'ESW-1001',
                'package_name' => 'Standard',
                'amount_npr' => 200,
                'coins_credited' => 25,
                'status' => 'completed',
                'gateway_payload' => json_encode(['status' => 'success']),
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ],
            [
                'user_id' => $buyerId,
                'gateway' => 'khalti',
                'external_transaction_id' => 'KHL-1002',
                'package_name' => 'Starter',
                'amount_npr' => 100,
                'coins_credited' => 10,
                'status' => 'completed',
                'gateway_payload' => json_encode(['status' => 'success']),
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
        ]);

        DB::table('coin_transactions')->insert([
            [
                'user_id' => $primaryUserId,
                'amount' => 5,
                'type' => 'bonus',
                'balance_before' => 0,
                'balance_after' => 5,
                'related_type' => 'signup_bonus',
                'related_id' => null,
                'description' => 'Welcome bonus credited',
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(10),
            ],
            [
                'user_id' => $primaryUserId,
                'amount' => 25,
                'type' => 'purchase',
                'balance_before' => 5,
                'balance_after' => 30,
                'related_type' => 'payment',
                'related_id' => null,
                'description' => 'Standard pack purchased via Esewa',
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ],
            [
                'user_id' => $primaryUserId,
                'amount' => -5,
                'type' => 'spent',
                'balance_before' => 30,
                'balance_after' => 25,
                'related_type' => 'property_list',
                'related_id' => $approvedOne,
                'description' => 'Listed property',
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ],
            [
                'user_id' => $primaryUserId,
                'amount' => -15,
                'type' => 'spent',
                'balance_before' => 25,
                'balance_after' => 10,
                'related_type' => 'property_boost',
                'related_id' => $approvedOne,
                'description' => 'Featured boost applied',
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'user_id' => $primaryUserId,
                'amount' => 8,
                'type' => 'admin_adjustment',
                'balance_before' => 10,
                'balance_after' => 18,
                'related_type' => 'manual_adjustment',
                'related_id' => null,
                'description' => 'Support bonus for launch testing',
                'created_at' => now()->subDay(),
                'updated_at' => now()->subDay(),
            ],
        ]);

        DB::table('notifications')->insert([
            [
                'user_id' => $primaryUserId,
                'type' => 'listing',
                'title' => 'Property approved',
                'body' => 'Your Baneshwor apartment is now live on the marketplace.',
                'is_read' => false,
                'related_type' => 'property',
                'related_id' => $approvedOne,
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'user_id' => $primaryUserId,
                'type' => 'wallet',
                'title' => 'Coins added',
                'body' => 'Standard pack purchase completed successfully via Esewa.',
                'is_read' => true,
                'related_type' => 'payment',
                'related_id' => null,
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ],
            [
                'user_id' => $primaryUserId,
                'type' => 'boost',
                'title' => 'Featured boost active',
                'body' => 'Your apartment listing now appears in featured inventory.',
                'is_read' => false,
                'related_type' => 'property',
                'related_id' => $approvedOne,
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
        ]);
    }
}
