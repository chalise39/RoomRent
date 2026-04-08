<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ApiTokenService
{
    public function issue(int $userId, string $name = 'mobile'): array
    {
        $plain = Str::random(64);
        $expiresAt = now()->addDays((int) config('security.api_token_ttl_days', 30));

        DB::table('api_tokens')->insert([
            'user_id' => $userId,
            'name' => $name,
            'token_hash' => hash('sha256', $plain),
            'expires_at' => $expiresAt,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'token' => $plain,
            'type' => 'Bearer',
            'expires_at' => $expiresAt->toIso8601String(),
        ];
    }

    public function revokeByPlainToken(string $plainToken): void
    {
        DB::table('api_tokens')
            ->where('token_hash', hash('sha256', $plainToken))
            ->update([
                'revoked_at' => now(),
                'updated_at' => now(),
            ]);
    }
}
