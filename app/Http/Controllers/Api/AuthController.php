<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * 🔹 Login API (menghasilkan token Sanctum)
     */
    public function login(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Cek user berdasarkan email
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah.',
            ], 401);
        }

        // Hapus token lama biar cuma 1 aktif
        $user->tokens()->delete();

        // Buat token baru
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil!',
            'token_type' => 'Bearer',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'nama' => $user->nama,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ]);
    }

    /**
     * 🔹 Logout API
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil. Token sudah dihapus.',
        ]);
    }


    // app/Http/Controllers/Api/AuthController.php

public function loginWithGoogle(Request $request)
{
    $validator = Validator::make($request->all(), [
        'google_id' => 'required|string',
        'email' => 'required|email',
        'name' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $validator->errors(),
        ], 422);
    }

    // Cek apakah user dengan google_id atau email ini sudah terdaftar
    $user = User::where('google_id', $request->google_id)
                ->orWhere('email', $request->email)
                ->first();

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Akun Google Anda belum terdaftar. Silakan daftar terlebih dahulu melalui website.',
        ], 404);
    }

    // Jika user ketemu tapi google_id nya belum di-set, update
    if (empty($user->google_id)) {
        $user->google_id = $request->google_id;
        $user->save();
    }

    // Hapus token lama
    $user->tokens()->delete();

    // Buat token baru
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'Login dengan Google berhasil!',
        'token_type' => 'Bearer',
        'token' => $token,
        'user' => [
            'id' => $user->id,
            'nama' => $user->nama,
            'email' => $user->email,
            'role' => $user->role,
            'nik' => $user->nik,
            'no_hp' => $user->no_hp,
            'alamat' => $user->alamat,
        ]
    ]);
}
}
