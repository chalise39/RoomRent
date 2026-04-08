<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_signup_bonus_is_awarded_only_once_even_if_a_new_otp_exists(): void
    {
        $register = $this->post('/register', [
            'full_name' => 'Secure User',
            'email' => 'secure@example.com',
            'phone' => '9800000001',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $register->assertRedirect();

        $userId = DB::table('users')->where('email', 'secure@example.com')->value('id');
        $firstOtp = DB::table('otp_verifications')->where('user_id', $userId)->latest('id')->value('otp_code');

        $this->post("/verify/{$userId}", ['otp' => $firstOtp])
            ->assertRedirect('/dashboard');

        DB::table('otp_verifications')->insert([
            'user_id' => $userId,
            'otp_code' => '654321',
            'channel' => 'email',
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->post("/verify/{$userId}", ['otp' => '654321'])
            ->assertSessionHas('error', 'This account is already verified.');

        $this->assertSame(1, DB::table('coin_transactions')
            ->where('user_id', $userId)
            ->where('related_type', 'signup_bonus')
            ->count());
    }

    public function test_verified_user_cannot_request_another_otp(): void
    {
        $this->seed();

        $userId = DB::table('users')->where('email', 'sita@example.com')->value('id');

        $this->post("/verify/{$userId}/resend")
            ->assertSessionHas('error', 'This account is already verified.');
    }

    public function test_login_is_rate_limited_after_repeated_failures(): void
    {
        $this->seed();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', [
                'account_type' => 'user',
                'email' => 'sita@example.com',
                'password' => 'wrong-password',
            ])->assertSessionHas('error', 'Invalid user credentials.');
        }

        $this->post('/login', [
            'account_type' => 'user',
            'email' => 'sita@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }
}
