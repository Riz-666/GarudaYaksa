<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class SimpleSanctumAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated'
            ], 401);    
        }

        // ✅ PAKE SANCTUM HELPER (bypass infinite loop)
        $accessToken = PersonalAccessToken::findToken($token);

        if (!$accessToken) {
            \Log::error('❌ Invalid token - not found');
            return response()->json([
                'success' => false,
                'message' => 'Invalid token'
            ], 401);
        }

        // ✅ CEK TOKEN EXPIRED
        if ($accessToken->expires_at && $accessToken->expires_at->isPast()) {
            \Log::error('❌ Token expired');
            return response()->json([
                'success' => false,
                'message' => 'Token expired'
            ], 401);
        }

        // ✅ SET USER ID DI REQUEST (JANGAN LOAD USER MODEL)
        $request->attributes->set('auth_user_id', $accessToken->tokenable_id);
        $request->attributes->set('auth_token_id', $accessToken->id);

        \Log::info('✅ SimpleSanctumAuth: Token valid', [
            'user_id' => $accessToken->tokenable_id,
        ]);

        return $next($request);
    }
}
