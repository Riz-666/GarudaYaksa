<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
            // Split token: "12|abc123" -> hash only "abc123"
            if (strpos($token, '|') !== false) {
                $tokenParts = explode('|', $token, 2);
                $plainToken = $tokenParts[1];
                $tokenHash = hash('sha256', $plainToken);
            } else {
                $tokenHash = hash('sha256', $token);
            }

            // Query token
            $personalAccessToken = DB::table('personal_access_tokens')
                ->where('token', $tokenHash)
                ->first();

            if (!$personalAccessToken) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or expired token'
                ], 401);
            }

            // Check expiry
            if ($personalAccessToken->expires_at && now()->greaterThan($personalAccessToken->expires_at)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token expired'
                ], 401);
            }

            // Load user
            $user = DB::table('users')
                ->where('id', $personalAccessToken->tokenable_id)
                ->whereNull('deleted_at')
                ->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 401);
            }
            
            // Check role
            if (!in_array($user->role, $roles)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden - You do not have permission',
                    'your_role' => $user->role,
                    'required_roles' => $roles,
                ], 403);
            }

            // ✅ FIX: Set user ke request attributes (bukan merge)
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
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
