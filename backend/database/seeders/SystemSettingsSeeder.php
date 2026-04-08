<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        DB::table('system_settings')->upsert([
            ['setting_key' => 'signup_bonus_coins', 'setting_value' => '5', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'list_property_cost', 'setting_value' => '5', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'view_property_cost', 'setting_value' => '2', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'contact_owner_cost', 'setting_value' => '3', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'edit_property_cost', 'setting_value' => '2', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'refresh_listing_cost', 'setting_value' => '3', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'highlight_boost_cost', 'setting_value' => '10', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'featured_boost_cost', 'setting_value' => '15', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'premium_boost_cost', 'setting_value' => '20', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'boost_duration_days', 'setting_value' => '7', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'max_images_per_property', 'setting_value' => '15', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'property_expiry_days', 'setting_value' => '90', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'approval_deadline_hours', 'setting_value' => '48', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'brand_company_name', 'setting_value' => 'RealEstate Nepal', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'brand_short_name', 'setting_value' => 'RE', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'brand_tagline', 'setting_value' => 'Coin-Based Marketplace', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'brand_support_email', 'setting_value' => 'admin@realestate.np', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'brand_support_phone', 'setting_value' => '+977-9800000000', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'brand_support_address', 'setting_value' => 'Kathmandu, Nepal', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'brand_footer_text', 'setting_value' => "Nepal's first coin-based real estate marketplace. Pay per use, no subscriptions.", 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'brand_privacy_label', 'setting_value' => 'Privacy Policy', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'brand_terms_label', 'setting_value' => 'Terms of Service', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'brand_contact_label', 'setting_value' => 'Contact Us', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'brand_logo_path', 'setting_value' => '', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'brand_favicon_path', 'setting_value' => '', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'platform_mode', 'setting_value' => 'free_for_all', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'free_until', 'setting_value' => '', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'list_property_mode', 'setting_value' => 'free', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'view_details_mode', 'setting_value' => 'free', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'contact_owner_mode', 'setting_value' => 'free', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'edit_property_mode', 'setting_value' => 'free', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'refresh_listing_mode', 'setting_value' => 'free', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'boost_mode', 'setting_value' => 'paid', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'payment_esewa_environment', 'setting_value' => 'sandbox', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'payment_esewa_product_code', 'setting_value' => 'EPAYTEST', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'payment_esewa_secret_key', 'setting_value' => '8gBm/:&EnhH.1/q', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'payment_khalti_environment', 'setting_value' => 'sandbox', 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'payment_khalti_website_url', 'setting_value' => config('app.url', 'http://localhost'), 'created_at' => $now, 'updated_at' => $now],
            ['setting_key' => 'payment_khalti_secret_key', 'setting_value' => '', 'created_at' => $now, 'updated_at' => $now],
        ], ['setting_key'], ['setting_value', 'updated_at']);
    }
}
