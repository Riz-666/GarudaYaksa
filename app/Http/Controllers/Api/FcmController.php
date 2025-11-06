<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FcmController extends Controller
{
    public function updateToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        try {
            // ✅ JANGAN PAKE Auth::user(), LANGSUNG AMBIL DARI REQUEST
            $userId = $request->attributes->get('auth_user_id');

            if (!$userId) {
                Log::error('❌ User ID not found in request');
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            Log::info('🔄 Updating FCM token', [
                'user_id' => $userId,
                'fcm_token' => substr($request->fcm_token, 0, 20) . '...',
            ]);

            // ✅ DIRECT DATABASE UPDATE (bypass Eloquent)
            DB::table('users')
                ->where('id', $userId)
                ->update([
                    'fcm_token' => $request->fcm_token,
                    'updated_at' => now(),
                ]);

            Log::info('✅ FCM token updated successfully', ['user_id' => $userId]);

            return response()->json([
                'success' => true,
                'message' => 'FCM token updated successfully',
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Error updating FCM token', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update FCM token',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function testNotification(Request $request)
{
    try {
        $userId = $request->attributes->get('auth_user_id');

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // ✅ AMBIL USER DARI DATABASE (bypass Eloquent)
        $user = \DB::table('users')->where('id', $userId)->first();

        if (!$user || !$user->fcm_token) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak punya FCM token'
            ], 400);
        }

        // ✅ KIRIM TEST NOTIFICATION
        $fcmService = new \App\Services\FcmService();
        $result = $fcmService->sendToUser(
            $user->fcm_token,
            'Test Notifikasi 🔥',
            'Ini adalah test notifikasi dari server. Kalau muncul, berarti FCM setup udah BENER!',
            ['type' => 'test', 'timestamp' => now()->toIso8601String()]
        );

        return response()->json([
            'success' => $result,
            'message' => $result ? '✅ Notifikasi berhasil dikirim!' : '❌ Gagal kirim notifikasi',
            'user' => [
                'id' => $user->id,
                'nama' => $user->nama,
                'has_token' => !empty($user->fcm_token),
            ]
        ]);
    } catch (\Exception $e) {
        \Log::error('❌ Test notification error: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}

public function deleteToken(Request $request)
{
    try {
        $userId = $request->attributes->get('auth_user_id');

        if (!$userId) {
            Log::error('❌ User ID not found in request');
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        Log::info('🗑️ Deleting FCM token', ['user_id' => $userId]);

        // ✅ Set fcm_token jadi NULL
        DB::table('users')
            ->where('id', $userId)
            ->update([
                'fcm_token' => null,
                'updated_at' => now(),
            ]);

        Log::info('✅ FCM token deleted successfully', ['user_id' => $userId]);

        return response()->json([
            'success' => true,
            'message' => 'FCM token deleted successfully',
        ]);
    } catch (\Exception $e) {
        Log::error('❌ Error deleting FCM token', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to delete FCM token',
            'error' => $e->getMessage(),
        ], 500);
    }
}
}
