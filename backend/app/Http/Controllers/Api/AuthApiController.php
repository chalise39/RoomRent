<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ApiTokenService;
use App\Services\MarketplaceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    public function __construct(
        private readonly MarketplaceService $marketplace,
        private readonly ApiTokenService $tokens
    ) {
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $userId = DB::table('users')->insertGetId([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'status' => 'active',
            'coin_balance' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $otp = $this->marketplace->createOtp($userId);

        $payload = [
            'user_id' => $userId,
            'otp_required' => true,
        ];

        if ($this->marketplace->shouldExposeOtpForDebug()) {
            $payload['dev_otp'] = $otp;
        }

        return response()->json([
            'success' => true,
            'data' => $payload,
            'message' => 'Registration successful. Verify OTP to activate the account.',
        ], 201);
    }

    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'otp' => ['required', 'string', 'size:6'],
        ]);

        try {
            $result = $this->marketplace->completeOtpVerification($data['user_id'], $data['otp']);
        } catch (\RuntimeException $e) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'INVALID_OTP',
                    'message' => $e->getMessage(),
                ],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $result['user'],
                'bonus_awarded' => $result['bonus_awarded'],
                'bonus' => $result['bonus'],
            ],
            'message' => 'OTP verified successfully.',
        ]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = DB::table('users')->where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'INVALID_CREDENTIALS',
                    'message' => 'Invalid email or password.',
                ],
            ], 401);
        }

        if (! $user->email_verified_at || ! $user->phone_verified_at) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'OTP_REQUIRED',
                    'message' => 'Verify OTP before logging in.',
                ],
            ], 403);
        }

        $token = $this->tokens->issue($user->id, $data['device_name'] ?? 'mobile');

        return response()->json([
            'success' => true,
            'data' => [
                'token' => $token['token'],
                'token_type' => $token['type'],
                'expires_at' => $token['expires_at'],
                'user' => DB::table('users')->find($user->id),
            ],
            'message' => 'Login successful.',
        ]);
    }

    public function me(Request $request)
    {
        $userId = (int) $request->attributes->get('api_user_id');

        return response()->json([
            'success' => true,
            'data' => [
                'user' => DB::table('users')->find($userId),
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $plain = $request->bearerToken() ?: $request->header('X-Api-Token');

        if ($plain) {
            $this->tokens->revokeByPlainToken($plain);
        }

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }
}
