<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * The main marketplace pages should respond successfully.
     */
    public function test_main_pages_render_successfully(): void
    {
        $this->seed();

        $userId = DB::table('users')->value('id');
        $adminId = DB::table('admin_users')->value('id');

        $this->get('/')->assertOk();
        $this->get('/properties')->assertOk();
        $this->withSession(['user_id' => $userId])->get('/dashboard')->assertOk();
        $this->withSession(['admin_user_id' => $adminId])->get('/admin')->assertOk();
        $this->get('/api/health')->assertOk();
    }

    public function test_user_can_create_property_with_uploaded_image(): void
    {
        Storage::fake('public');
        $this->seed();

        DB::table('system_settings')->updateOrInsert(
            ['setting_key' => 'platform_mode'],
            ['setting_value' => 'coin_only', 'created_at' => now(), 'updated_at' => now()]
        );

        $userId = DB::table('users')->value('id');
        $beforeBalance = DB::table('users')->where('id', $userId)->value('coin_balance');

        $response = $this->withSession(['user_id' => $userId])->post('/properties', [
            'title' => 'Uploaded Image Listing',
            'description' => 'Listing created with an uploaded image file.',
            'property_type' => 'apartment',
            'province' => 'Bagmati',
            'district' => 'Kathmandu',
            'area' => 'Boudha',
            'exact_address' => 'Boudha Stupa Road',
            'bedrooms' => 2,
            'bathrooms' => 1,
            'area_value' => 900,
            'area_unit' => 'sqft',
            'price' => 4500000,
            'contact_name' => 'Sita Sharma',
            'contact_phone' => '9812345678',
            'contact_email' => 'sita@example.com',
            'image_files' => [UploadedFile::fake()->image('listing.jpg')],
            'features' => 'parking,lift',
        ]);

        $response->assertRedirect('/dashboard');

        $propertyId = DB::table('properties')->where('title', 'Uploaded Image Listing')->value('id');

        $this->assertNotNull($propertyId);
        $this->assertDatabaseHas('property_images', ['property_id' => $propertyId]);
        $this->assertDatabaseHas('coin_transactions', ['user_id' => $userId, 'related_type' => 'property_list']);
        $this->assertLessThan($beforeBalance, DB::table('users')->where('id', $userId)->value('coin_balance'));
    }

    public function test_property_listing_is_free_when_platform_mode_is_free_for_all(): void
    {
        Storage::fake('public');
        $this->seed();

        DB::table('system_settings')->updateOrInsert(
            ['setting_key' => 'platform_mode'],
            ['setting_value' => 'free_for_all', 'created_at' => now(), 'updated_at' => now()]
        );

        $userId = DB::table('users')->value('id');
        $beforeBalance = DB::table('users')->where('id', $userId)->value('coin_balance');

        $response = $this->withSession(['user_id' => $userId])->post('/properties', [
            'title' => 'Free Listing',
            'description' => 'This should not deduct coins.',
            'property_type' => 'apartment',
            'province' => 'Bagmati',
            'district' => 'Kathmandu',
            'area' => 'Lalitpur',
            'exact_address' => 'Jawalakhel',
            'bedrooms' => 2,
            'bathrooms' => 1,
            'area_value' => 800,
            'area_unit' => 'sqft',
            'price' => 3500000,
            'contact_name' => 'Sita Sharma',
            'contact_phone' => '9812345678',
            'contact_email' => 'sita@example.com',
            'image_files' => [UploadedFile::fake()->image('free-listing.jpg')],
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertSame($beforeBalance, DB::table('users')->where('id', $userId)->value('coin_balance'));
        $this->assertDatabaseMissing('coin_transactions', ['user_id' => $userId, 'related_type' => 'property_list']);
    }

    public function test_admin_can_override_user_for_free_access(): void
    {
        $this->seed();

        $adminId = DB::table('admin_users')->value('id');
        $userId = DB::table('users')->where('email', 'sita@example.com')->value('id');

        $response = $this->withSession(['admin_user_id' => $adminId])->post("/admin/users/{$userId}/access", [
            'wallet_mode' => 'free',
            'free_access_until' => now()->addDays(7)->format('Y-m-d H:i:s'),
        ]);

        $response->assertSessionHas('success', 'User access updated successfully.');
        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'wallet_mode' => 'free',
        ]);
    }

    public function test_property_view_count_increments_once_for_a_viewer_session(): void
    {
        $this->seed();

        $propertyId = DB::table('properties')->where('status', 'approved')->value('id');

        $this->get("/properties/{$propertyId}")->assertOk();
        $this->assertSame(1, DB::table('properties')->where('id', $propertyId)->value('view_count'));

        $this->get("/properties/{$propertyId}")->assertOk();
        $this->assertSame(1, DB::table('properties')->where('id', $propertyId)->value('view_count'));
    }

    public function test_user_can_toggle_property_favorite(): void
    {
        $this->seed();

        $userId = DB::table('users')->where('email', 'sita@example.com')->value('id');
        $propertyId = DB::table('properties')->where('status', 'approved')->value('id');

        $this->withSession(['user_id' => $userId])
            ->post("/properties/{$propertyId}/favorite")
            ->assertSessionHas('success', 'Property saved to favorites.');

        $this->assertDatabaseHas('favorites', [
            'user_id' => $userId,
            'property_id' => $propertyId,
        ]);

        $this->withSession(['user_id' => $userId])
            ->post("/properties/{$propertyId}/favorite")
            ->assertSessionHas('success', 'Property removed from favorites.');

        $this->assertDatabaseMissing('favorites', [
            'user_id' => $userId,
            'property_id' => $propertyId,
        ]);
    }

    public function test_unavailable_property_cannot_charge_viewer_for_unlock(): void
    {
        $this->seed();

        $userId = DB::table('users')->where('email', 'ramesh@example.com')->value('id');
        $propertyId = DB::table('properties')->where('availability_status', 'reserved')->value('id');
        $beforeBalance = DB::table('users')->where('id', $userId)->value('coin_balance');

        $response = $this->withSession(['user_id' => $userId])->post("/properties/{$propertyId}/unlock-details");

        $response->assertSessionHas('error');
        $this->assertSame($beforeBalance, DB::table('users')->where('id', $userId)->value('coin_balance'));
        $this->assertDatabaseMissing('property_unlocks', [
            'user_id' => $userId,
            'property_id' => $propertyId,
            'unlock_type' => 'details',
        ]);
    }

    public function test_owner_can_mark_property_inactive_and_reactivate_it(): void
    {
        $this->seed();

        DB::table('system_settings')->updateOrInsert(
            ['setting_key' => 'platform_mode'],
            ['setting_value' => 'coin_only', 'created_at' => now(), 'updated_at' => now()]
        );

        $userId = DB::table('users')->where('email', 'sita@example.com')->value('id');
        $propertyId = DB::table('properties')->where('availability_status', 'available')->value('id');

        $this->withSession(['user_id' => $userId])->post("/properties/{$propertyId}/availability", [
            'availability_status' => 'inactive',
            'available_from' => '',
            'available_until' => '',
        ])->assertSessionHas('success', 'Availability updated successfully.');

        $beforeBalance = DB::table('users')->where('id', $userId)->value('coin_balance');

        $this->withSession(['user_id' => $userId])->post("/properties/{$propertyId}/availability", [
            'availability_status' => 'available',
            'available_from' => now()->format('Y-m-d H:i:s'),
            'available_until' => now()->addDays(10)->format('Y-m-d H:i:s'),
        ])->assertSessionHas('success', 'Property reactivated successfully.');

        $this->assertDatabaseHas('properties', [
            'id' => $propertyId,
            'availability_status' => 'available',
        ]);
        $this->assertLessThan($beforeBalance, DB::table('users')->where('id', $userId)->value('coin_balance'));
    }
}
