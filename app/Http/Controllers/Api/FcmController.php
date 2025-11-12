<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FcmController extends Controller
{
    /**
     * Update FCM Token
     */
    public function updateToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string|max:255',
            'device_id' => 'required|string|max:255',
        ]);

        try {
            $userId = $request->attributes->get('auth_user_id');

            if (!$userId) {
                Log::warning('[FCM] Unauthorized token update attempt');
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            $user = DB::table('users')->where('id', $userId)->first();

            if (!$user) {
                Log::error('[FCM] User not found', ['user_id' => $userId]);
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan',
                ], 404);
            }

            Log::info('[FCM] Update token request', [
                'user_id' => $userId,
                'email' => $user->email,
                'stored_device' => $user->device_id,
                'request_device' => $request->device_id,
            ]);

            // VALIDASI DEVICE (LEBIH KETAT)
            if ($user->device_id && $user->device_id !== $request->device_id) {
                Log::warning("[FCM] Device mismatch", [
                    'user_id' => $userId,
                    'stored_device' => $user->device_id,
                    'request_device' => $request->device_id,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Device tidak dikenali. Silakan login ulang.',
                ], 403);
            }

            // UPDATE FCM TOKEN + DEVICE_ID
            DB::table('users')
                ->where('id', $userId)
                ->update([
                    'fcm_token' => $request->fcm_token,
                    'device_id' => $request->device_id,
                    'updated_at' => now(),
                ]);

            Log::info('[FCM] Token updated successfully', [
                'user_id' => $userId,
                'device_id' => $request->device_id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'FCM token updated successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('[FCM] Token update failed', [
                'user_id' => $request->attributes->get('auth_user_id'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update FCM token',
                'error' => app()->environment('production') ? null : $e->getMessage(),
            ], 500);
        }
    }

    /**
     * FIXED: Delete FCM Token dengan better error handling
     */
    public function deleteToken(Request $request)
    {
        try {
            // Coba ambil dari middleware dulu
            $userId = $request->attributes->get('auth_user_id');

            // Kalau tidak ada, coba dari Sanctum user() sebagai fallback
            if (!$userId) {
                $user = $request->user();

                if ($user) {
                    $userId = $user->id;
                    Log::info('[FCM] User ID retrieved from Sanctum user()', ['user_id' => $userId]);
                } else {
                    Log::warning('[FCM] No user found - skipping FCM delete but returning success');

                    // Return success anyway (biar logout bisa lanjut)
                    return response()->json([
                        'success' => true,
                        'message' => 'FCM token cleared (no active session)',
                    ]);
                }
            }

            Log::info('[FCM] Delete token request', [
                'user_id' => $userId,
            ]);

            // Cek apakah user ada
            $userExists = DB::table('users')->where('id', $userId)->exists();

            if (!$userExists) {
                Log::warning('[FCM] User not found in database', ['user_id' => $userId]);

                // Return success anyway (user sudah tidak ada = token juga tidak ada)
                return response()->json([
                    'success' => true,
                    'message' => 'FCM token cleared (user not found)',
                ]);
            }

            // HAPUS FCM TOKEN & DEVICE_ID
            DB::table('users')
                ->where('id', $userId)
                ->update([
                    'fcm_token' => null,
                    'device_id' => null,
                    'updated_at' => now(),
                ]);

            Log::info('[FCM] Token deleted successfully', [
                'user_id' => $userId,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'FCM token deleted successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('[FCM] Token delete failed', [
                'user_id' => $request->attributes->get('auth_user_id'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Return success anyway (jangan halangi logout)
            return response()->json([
                'success' => true,
                'message' => 'FCM token cleared (with error)',
            ]);
        }
    }
}
