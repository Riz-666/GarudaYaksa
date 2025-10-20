<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Show the form for editing profile.
     * Note: The {id} in the route is not used here, as it should be the logged-in user's profile.
     */
    public function edit($id)
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        // Opsional: Cek apakah $id cocok dengan ID user yang login
        if ($user->id != $id) {
            return redirect()->back()->with('error', 'Terjadi Kesalahan Saat Mengakses Halaman');
        }

        return view('kepsek.profile', compact('user'));
    }

    /**
     * Update the profile data.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id, // Unique kecuali untuk user ini
            'nik' => 'required|string|size:16 |min:16||unique:users,nik,' . $user->id, // Unique kecuali untuk user ini
            'no_hp' => 'required|string|min:10|max:12',
            'alamat' => 'required|string',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.size' => 'NIK harus 16 digit.',
            'nik.unique' => 'NIK sudah digunakan oleh akun lain.',
            'no_hp.required' => 'No. HP wajib diisi.',
            'no_hp.min' => 'No. HP Minimal 10 Digit.',
            'alamat.required' => 'Alamat wajib diisi.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('swal_title', 'Validasi Gagal!')
                ->with('swal_text', 'Periksa kembali data yang Anda masukkan.')
                ->with('swal_icon', 'error');
        }

        $user->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'nik' => $request->nik,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('kepsek.profile.edit', ['id' => $user->id])
            ->with('swal_title', 'Profile Berhasil Diperbarui!')
            ->with('swal_text', 'Data profil Anda telah diperbarui.')
            ->with('swal_icon', 'success');
    }

    /**
     * Change the password.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        \Log::info('UpdatePassword Debug:', [
            'user_id' => $user->id,
            'user_google_id' => $user->google_id,
            'user_password_hash' => $user->password, // Hati-hati dengan ini di production
            'has_default_password' => $user->hasDefaultPassword(),
            'request_input' => $request->all(), // Melihat semua input
        ]);

        $requiresCurrentPassword = !($user->google_id && $user->hasDefaultPassword());

        \Log::info('UpdatePassword Logic:', [
            'requires_current_password' => $requiresCurrentPassword,
        ]);

        // --- Siapkan aturan validasi ---
        $rules = [
            'new_password' => ['required', 'string', 'confirmed', Password::min(8)],
        ];

        if ($requiresCurrentPassword) {
            $rules['current_password'] = 'required|string';
        }

        \Log::info('UpdatePassword Validation Rules:', $rules); // Log aturan yang dibuat

        // --- Jalankan Validasi ---
        $validator = Validator::make($request->all(), $rules, [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if ($validator->fails()) {
            \Log::info('UpdatePassword Validation Failed:', $validator->errors()->toArray()); // Log error validasi
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('swal_title', 'Validasi Gagal!')
                ->with('swal_text', 'Periksa kembali data yang Anda masukkan.')
                ->with('swal_icon', 'error');
        }

        // --- Cek Current Password (jika diperlukan) ---
        if ($requiresCurrentPassword) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->withInput()
                    ->with('swal_title', 'Password Lama Salah!')
                    ->with('swal_text', 'Password lama yang Anda masukkan tidak benar.')
                    ->with('swal_icon', 'error');
            }
        }

        // --- Update Password ---
        $user->update([
            'password' => Hash::make($request->new_password),
            // Jika kamu tetap ingin menggunakan kolom 'has_set_local_password' nanti,
            // kamu bisa update di sini juga: 'has_set_local_password' => true
        ]);

        return redirect()->route('kepsek.profile.edit', ['id' => $user->id])
            ->with('swal_title', 'Password Berhasil Diubah!')
            ->with('swal_text', 'Password Anda telah diperbarui.')
            ->with('swal_icon', 'success');
    }
}
