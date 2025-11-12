<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Google\Client as GoogleClient;

class AuthController extends Controller
{
    /**
     * 🔹 Login API (menghasilkan token Sanctum)
     */
    public function login(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|string|email|max:255',
        'password' => 'required|string|min:6|max:255',
        'device_id' => 'nullable|string|max:255',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $validator->errors(),
        ], 422);
    }

    $email = filter_var($request->email, FILTER_SANITIZE_EMAIL);
    $email = strtolower(trim($email));

    // 🔹 Kunci unik limiter per email + IP
    $key = Str::lower($email) . '|' . $request->ip();

    // 🔹 Maks 5 percobaan gagal, cooldown 60 detik total
    $maxAttempts = 5;
    $decaySeconds = 60;

    // 🔹 Cek apakah sudah terlalu banyak percobaan gagal
    if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
        $seconds = RateLimiter::availableIn($key);
        return response()->json([
            'success' => false,
            'message' => "Terlalu banyak percobaan login gagal. Coba lagi dalam {$seconds} detik.",
        ], 429);
    }

    // 🔹 Cek user dan password
    $user = User::where('email', $email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        // hit tapi jangan akumulatif parah, reset window tiap gagal
        RateLimiter::hit($key, $decaySeconds);
        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah.',
        ], 401);
    }

    // Login sukses → reset counter limiter
    RateLimiter::clear($key);


    $deviceId = $request->device_id;

    if ($user->device_id && $deviceId && $user->device_id !== $deviceId) {
        Log::warning("Login attempt from different device", [
            'user_id' => $user->id,
            'stored_device' => $user->device_id,
            'request_device' => $deviceId,
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Akun Anda sudah aktif di perangkat lain. Logout dari perangkat tersebut terlebih dahulu.',
        ], 403);
    }

    if ($deviceId) {
        $user->device_id = $deviceId;
        $user->save();
    }

    $user->tokens()->delete();

    $token = $user->createToken('auth_token', ['*'], now()->addDays(7))->plainTextToken;

    $maskedToken = strlen($token) > 10
        ? substr($token,0,6).'...'.substr($token,-4)
        : $token;

    Log::info('Login berhasil', [
        'user_id' => $user->id,
        'token' => $maskedToken,  // ini aman, token asli tidak ditulis penuh
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Login berhasil!',
        'token_type' => 'Bearer',
        'token' => $token,
        'expires_at' => now()->addDays(7)->toIso8601String(),
        'user' => [
            'id' => $user->id,
            'nama' => $user->nama,
            'email' => $user->email,
            'role' => $user->role,
            'nik' => $user->nik,
            'no_hp' => $user->no_hp,
            'alamat' => $user->alamat,
            'is_profile_complete' => $user->isProfileComplete(), // TAMBAH INI
        ]
    ]);
}

    /**
     * FIXED: Logout dengan proper error handling
     */
    public function logout(Request $request)
    {
        try {
            Log::info('[LOGOUT] Starting logout process');

            // Ambil user_id dari middleware
            $userId = $request->attributes->get('auth_user_id');

            if (!$userId) {
                Log::warning('[LOGOUT] User ID not found in request attributes');

                // Coba ambil dari Sanctum user() sebagai fallback
                $user = $request->user();

                if ($user) {
                    $userId = $user->id;
                    Log::info('[LOGOUT] User ID retrieved from Sanctum user()', ['user_id' => $userId]);
                } else {
                    Log::error('[LOGOUT] Cannot determine user ID');
                    return response()->json([
                        'success' => false,
                        'message' => 'User tidak ditemukan atau token tidak valid.',
                    ], 401);
                }
            }

            // Ambil user dari database
            $user = User::find($userId);

            if (!$user) {
                Log::error('[LOGOUT] User not found in database', ['user_id' => $userId]);
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan.',
                ], 404);
            }

            Log::info('[LOGOUT] User found', [
                'user_id' => $userId,
                'email' => $user->email,
                'role' => $user->role,
            ]);

            // Reset FCM token & Device ID
            $user->fcm_token = null;
            $user->device_id = null;
            $user->save();

            Log::info('[LOGOUT] FCM Token & Device ID cleared', ['user_id' => $userId]);

            // Hapus SEMUA token Sanctum milik user ini
            $deletedCount = $user->tokens()->delete();
            Log::info('[LOGOUT] Sanctum tokens deleted', [
                'user_id' => $userId,
                'tokens_deleted' => $deletedCount,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Logout berhasil. Token dan data perangkat telah dihapus.',
            ], 200);

        } catch (\Exception $e) {
            Log::error('[LOGOUT] Exception occurred', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->attributes->get('auth_user_id'),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Logout gagal karena kesalahan server.',
                'error' => app()->environment('production') ? null : $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 🔹 Login dengan Google
     */
    public function loginWithGoogle(Request $request)
    {
        Log::info('[BACKEND] Google login attempt', [
            'has_id_token' => !empty($request->id_token),
            'has_device_id' => !empty($request->device_id),
        ]);

        $validator = Validator::make($request->all(), [
            'id_token' => 'required|string',
            'device_id' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            Log::error('[BACKEND] Validation failed', [
                'errors' => $validator->errors()->toArray(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $client = new GoogleClient(['client_id' => env('GOOGLE_MOBILE_CLIENT_ID')]);

            Log::info('[BACKEND] Verifying Google token...');
            Log::info('GOOGLE_CLIENT_ID ENV', ['value' => env('GOOGLE_MOBILE_CLIENT_ID')]);

            $payload = $client->verifyIdToken($request->id_token);

            if (!$payload) {
                Log::error('[BACKEND] Google token verification failed - payload is null');

                return response()->json([
                    'success' => false,
                    'message' => 'Token Google tidak valid. Silakan coba lagi.',
                ], 401);
            }

            $googleId = $payload['sub'];
            $email = $payload['email'];
            $name = $payload['name'];

            Log::info('[BACKEND] Google token verified', [
                'email' => $email,
                'google_id' => substr($googleId, 0, 10) . '...',
            ]);

        } catch (\Google_Service_Exception $e) {
            Log::error('[BACKEND] Google API error', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memverifikasi token Google. Silakan coba lagi.',
            ], 401);

        } catch (\Exception $e) {
            Log::error('[BACKEND] Google token verification exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat verifikasi. Silakan coba lagi.',
            ], 500);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            Log::warning('[BACKEND] User not found', [
                'email' => $email,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Akun Google Anda belum terdaftar. Silakan daftar terlebih dahulu melalui website.',
            ], 404);
        }

        Log::info('[BACKEND] User found in database', [
            'user_id' => $user->id,
            'nama' => $user->nama,
        ]);

        if (empty($user->google_id)) {
            $user->google_id = $googleId;
            Log::info('[BACKEND] Updating google_id for user', [
                'user_id' => $user->id,
            ]);
        }

        $deviceId = $request->device_id;

        if ($user->device_id && $deviceId && $user->device_id !== $deviceId) {
            Log::warning("[BACKEND] Login attempt from different device", [
                'user_id' => $user->id,
                'stored_device' => $user->device_id,
                'request_device' => $deviceId,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Akun Anda sudah aktif di perangkat lain. Logout dari perangkat tersebut terlebih dahulu.',
            ], 403);
        }

        if ($deviceId) {
            $user->device_id = $deviceId;
            Log::info('[BACKEND] Updating device_id', [
                'user_id' => $user->id,
                'device_id' => $deviceId,
            ]);
        }

        $user->save();

        $user->tokens()->delete();

        $token = $user->createToken('auth_token', ['*'], now()->addDays(7))->plainTextToken;

        Log::info('[BACKEND] Google login successful', [
            'user_id' => $user->id,
            'email' => $user->email,
            'device_id' => $deviceId,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Login dengan Google berhasil!',
            'token_type' => 'Bearer',
            'token' => $token,
            'expires_at' => now()->addDays(7)->toIso8601String(),
            'user' => [
                'id' => $user->id,
                'nama' => $user->nama,
                'email' => $user->email,
                'role' => $user->role,
                'nik' => $user->nik,
                'no_hp' => $user->no_hp,
                'alamat' => $user->alamat,
                'is_profile_complete' => $user->isProfileComplete(), // TAMBAH INI
            ]
        ]);
    }

    /**
     * 🔹 Get Current User
     */
    public function me(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan',
                ], 401);
            }

            return response()->json([
    'success' => true,
    'user' => [
        'id' => $user->id,
        'nama' => $user->nama,
        'email' => $user->email,
        'role' => $user->role,
        'nik' => $user->nik,
        'no_hp' => $user->no_hp,
        'alamat' => $user->alamat,
        'is_profile_complete' => $user->isProfileComplete(), // TAMBAH INI
    ]
]);
        } catch (\Exception $e) {
            Log::error('Get me error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data user',
            ], 500);
        }
    }
}
