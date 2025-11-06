<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function edit($id)
    {
        $user = Auth::user();

        if ($user->id != $id) {
            abort(403, 'Unauthorized action.');
        }

        return view('ortu.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => [
                'required',
                'email', // ✅ Tidak pakai dns check (aman)
                'max:255',
                'unique:users,email,' . $user->id
            ],
            'nik' => [
                'required',
                'digits:16', // ✅ Fix typo, hanya angka
                'unique:users,nik,' . $user->id
            ],
            'no_hp' => [
                'required',
                'string', // ✅ Masih terima string (backward compatible)
                'min:10',
                'max:15' // ✅ Sedikit lebih longgar
            ],
            'alamat' => [
                'required',
                'string',
                'max:1000' // ✅ Lebih longgar
            ],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'nik.unique' => 'NIK sudah digunakan oleh akun lain.',
            'no_hp.required' => 'No. HP wajib diisi.',
            'no_hp.min' => 'No. HP minimal 10 digit.',
            'no_hp.max' => 'No. HP maksimal 15 digit.',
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

        // ✅ Strip tags untuk XSS protection
        $user->update([
            'nama' => strip_tags($request->nama),
            'email' => $request->email,
            'nik' => $request->nik,
            'no_hp' => $request->no_hp,
            'alamat' => strip_tags($request->alamat),
        ]);

        return redirect()->route('ortu.profile.edit', ['id' => $user->id])
            ->with('swal_title', 'Profile Berhasil Diperbarui!')
            ->with('swal_text', 'Data profil Anda telah diperbarui.')
            ->with('swal_icon', 'success');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        // ✅ HAPUS semua logging sensitif di production
        // Atau minimal wrap dengan config check
        if (config('app.debug')) {
            \Log::debug('UpdatePassword Request:', [
                'user_id' => $user->id,
                'has_google_id' => !is_null($user->google_id),
            ]);
        }

        $requiresCurrentPassword = !($user->google_id && $user->hasDefaultPassword());

        $rules = [
            'new_password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8) // ✅ Tetap simple, tidak strict
            ],
        ];

        if ($requiresCurrentPassword) {
            $rules['current_password'] = 'required|string';
        }

        $validator = Validator::make($request->all(), $rules, [
            'current_password.required' => 'Password lama wajib diisi.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('swal_title', 'Validasi Gagal!')
                ->with('swal_text', 'Periksa kembali data yang Anda masukkan.')
                ->with('swal_icon', 'error');
        }

        if ($requiresCurrentPassword) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->withInput()
                    ->with('swal_title', 'Password Lama Salah!')
                    ->with('swal_text', 'Password lama yang Anda masukkan tidak benar.')
                    ->with('swal_icon', 'error');
            }
        }

        $user->update([
            'password' => Hash::make($request->new_password),
            'has_set_local_password' => true,
        ]);

        return redirect()->route('ortu.profile.edit', ['id' => $user->id])
            ->with('swal_title', 'Password Berhasil Diubah!')
            ->with('swal_text', 'Password Anda telah diperbarui.')
            ->with('swal_icon', 'success');
    }

    /**
 * Check if user profile is complete (untuk validasi download APK)
 */

public function checkCompletion()
{
    $user = Auth::user();

    if ($user->role !== 'ortu') {
        return response()->json([
            'complete' => true
        ]);
    }

    $requiredFields = [
        'nik' => 'NIK',
        'alamat' => 'Alamat',
        'no_hp' => 'Nomor HP'
    ];

    $missingFields = [];

    foreach ($requiredFields as $field => $label) {
        if (empty($user->$field)) {
            $missingFields[] = $label;
        }
    }

    return response()->json([
        'complete' => empty($missingFields),
        'missing_fields' => $missingFields
    ]);
}
}
