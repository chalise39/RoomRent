<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MobileApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_mobile_auth_flow_returns_bearer_token(): void
    {
        $register = $this->postJson('/api/v1/auth/register', [
            'full_name' => 'Mobile User',
            'email' => 'mobile@example.com',
            'phone' => '9811111111',
            'password' => 'secret123',
        ]);

        $register->assertCreated()->assertJsonPath('success', true);
        $userId = $register->json('data.user_id');
        $otp = $register->json('data.dev_otp');

        $verify = $this->postJson('/api/v1/auth/verify-otp', [
            'user_id' => $userId,
            'otp' => $otp,
        ]);

        $verify->assertOk();

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'mobile@example.com',
            'password' => 'secret123',
            'device_name' => 'android',
        ]);

        $login->assertOk()->assertJsonStructure([
            'success',
            'data' => ['token', 'token_type', 'expires_at', 'user'],
        ]);
    }

    public function test_authenticated_mobile_user_can_fetch_wallet_and_properties(): void
    {
        $this->seed();

        $user = DB::table('users')->where('email', 'sita@example.com')->first();
        $token = app(\App\Services\ApiTokenService::class)->issue($user->id, 'ios')['token'];

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/wallet')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->getJson('/api/v1/properties')
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_expired_api_token_is_rejected(): void
    {
        $this->seed();

        $user = DB::table('users')->where('email', 'sita@example.com')->first();
        $token = app(\App\Services\ApiTokenService::class)->issue($user->id, 'ios')['token'];

        DB::table('api_tokens')
            ->where('token_hash', hash('sha256', $token))
            ->update([
                'expires_at' => Carbon::now()->subMinute(),
                'updated_at' => now(),
            ]);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/wallet')
            ->assertUnauthorized()
            ->assertJsonPath('error.code', 'TOKEN_EXPIRED');
    }
}
