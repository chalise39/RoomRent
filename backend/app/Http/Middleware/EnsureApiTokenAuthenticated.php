<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiTokenAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->bearerToken() ?: $request->header('X-Api-Token');

        if (! $header) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'UNAUTHENTICATED',
                    'message' => 'Missing API token.',
                ],
            ], 401);
        }

        $token = DB::table('api_tokens')
            ->where('token_hash', hash('sha256', $header))
            ->whereNull('revoked_at')
            ->first();

        if (! $token) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'INVALID_TOKEN',
                    'message' => 'Invalid API token.',
                ],
            ], 401);
        }

        if ($token->expires_at && Carbon::parse($token->expires_at)->isPast()) {
            DB::table('api_tokens')->where('id', $token->id)->update([
                'revoked_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'TOKEN_EXPIRED',
                    'message' => 'API token has expired.',
                ],
            ], 401);
        }

        DB::table('api_tokens')->where('id', $token->id)->update([
            'last_used_at' => now(),
            'updated_at' => now(),
        ]);

        $request->attributes->set('api_user_id', $token->user_id);
        $request->attributes->set('api_token_id', $token->id);

        return $next($request);
    }
}
