<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Log;

class ApiRoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'No token provided'
            ], 401);
        }

        try {
            $accessToken = PersonalAccessToken::findToken($token);

            if (!$accessToken) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or expired token'
                ], 401);
            }

            // ✅ Cek expiry
            if ($accessToken->expires_at && $accessToken->expires_at->isPast()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token expired'
                ], 401);
            }

            // ✅ Ambil user langsung dari tokenable (relasi Sanctum)
            $user = $accessToken->tokenable;

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 401);
            }

            if (!in_array($user->role, $roles)) {
                // log detail server-side
                Log::warning('Unauthorized role access attempt', [
                    'user_id' => $user->id,
                    'user_role' => $user->role,
                    'required_roles' => $roles,
                    'route' => $request->path(),
                    'ip' => $request->ip(),
                    'time' => now()->toIso8601String(),
                ]);

                // response ke client GENERIC
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden'
                ], 403);
            }


            // ✅ Simpan info user di request
            $request->attributes->set('auth_user_id', $user->id);
            $request->attributes->set('auth_user_name', $user->nama);
            $request->attributes->set('auth_user_role', $user->role);
            $request->attributes->set('auth_user_email', $user->email);

            return $next($request);

        } catch (\Exception $e) {
            Log::error('❌ ApiRoleMiddleware Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Authentication error',
                'error' => env('APP_DEBUG') ? $e->getMessage() : null
            ], 500);
        }
    }
}
