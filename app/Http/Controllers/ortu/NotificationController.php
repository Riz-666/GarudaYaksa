<?php

namespace App\Http\Controllers\ortu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse; // Tambahkan ini
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    // Fungsi sebelumnya (markAsRead untuk fetch - jika nanti fetch berjalan)
    public function markAsRead(Request $request): JsonResponse
    {
        Log::info('NotificationController@markAsRead (fetch) - Request DITERIMA', [
            'user_id' => Auth::id(),
            'user_role' => Auth::user() ? Auth::user()->role : 'NOT_LOGGED_IN',
            'request_type' => $request->input('type'),
            'session_id' => session()->getId(),
        ]);

        try {
            $validatedData = $request->validate([
                'type' => 'required|in:pendaftaran,testimoni,gallery,status'
            ]);

            $type = $validatedData['type'];

            if ($type === 'status') {
                Session::put('last_viewed_status_ortu', now());
                Log::info('NotificationController@markAsRead (fetch) - Session last_viewed_status_ortu DIPERBARUI', [
                    'user_id' => Auth::id(),
                    'timestamp' => now(),
                ]);
            }elseif ($type === 'kalender') { // TAMBAHAN BARU
                Session::put('last_viewed_kalender_ortu', now());
            }

            return response()->json(['success' => true]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('NotificationController@markAsRead (fetch) - Validasi GAGAL', [
                'errors' => $e->errors(),
                'user_id' => Auth::id(),
            ]);
            return response()->json(['error' => 'Validation failed', 'details' => $e->errors()], 422);

        } catch (\Exception $e) {
            Log::error('NotificationController@markAsRead (fetch) - ERROR INTERNAL SERVER', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
            ]);
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    // Fungsi BARU untuk redirect
    public function markAsReadAndRedirect(Request $request): RedirectResponse
    {
        Log::info('NotificationController@markAsReadAndRedirect - Request DITERIMA', [
            'user_id' => Auth::id(),
            'user_role' => Auth::user() ? Auth::user()->role : 'NOT_LOGGED_IN',
            'session_id' => session()->getId(),
        ]);

        // Tandai notifikasi status sebagai dilihat
        Session::put('last_viewed_status_ortu', now());
        Log::info('NotificationController@markAsReadAndRedirect - Session last_viewed_status_ortu DIPERBARUI', [
            'user_id' => Auth::id(),
            'timestamp' => now(),
        ]);

        // Redirect ke halaman status
        return redirect()->route('ortu.status');
    }
}
