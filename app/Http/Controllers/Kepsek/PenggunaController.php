<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class PenggunaController extends Controller
{
    public function index()
    {
        // UBAH BAGIAN INI: Simpan ke Cache
        $userId = auth()->id();
        $cacheKey = 'last_viewed_pengguna_' . $userId;
        \Cache::put($cacheKey, now(), now()->addYear());

        // Ambil semua user
        $users = User::orderByRaw('COALESCE(updated_at, created_at) DESC')->get();

        // Hitung jumlah user berdasarkan role
        $totalKepsek = User::where('role', 'kepsek')->count();
        $totalGuru = User::where('role', 'guru')->count();
        $totalOrtu = User::where('role', 'ortu')->count();
        $totalUsers = $users->count();

        // Kirim data ke view
        return view('kepsek.pengguna.pengguna', compact('users', 'totalKepsek', 'totalGuru', 'totalOrtu', 'totalUsers'));
    }

    public function store(Request $request)
    {

        // Cek jumlah kepsek jika role yang dipilih adalah kepsek
        if ($request->role === 'kepsek') {
            $totalKepsek = User::where('role', 'kepsek')->count();
            if ($totalKepsek >= 2) {
                return response()->json([
                    'errors' => ['role' => ['Maksimal hanya 2 Kepala Sekolah yang dapat didaftarkan.']]
                ], 422);
            }
        }

        // Validasi input
        $validator = Validator::make(
            $request->all(),
            [
                'nama' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'role' => 'required|in:kepsek,guru,ortu',
                'password' => 'required|string|min:8|confirmed',
                'nik' => 'nullable|string|max:16',
                'no_hp' => 'nullable|string|max:15',
                'alamat' => 'nullable|string',
            ],
            [
                'nama.required' => 'Nama wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar.',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
            ],
        );

        if ($validator->fails()) {
            return response()->json(
                [
                    'errors' => $validator->errors(),
                ],
                422,
            );
        }

        // Buat user baru
        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'nik' => $request->nik,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return response()->json(
            [
                'message' => 'Pengguna berhasil ditambahkan.',
                'user' => $user,
            ],
            201,
        );
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        // Kembalikan view partial untuk detail modal
        return view('kepsek.pengguna.detail', compact('user'))->render();
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        // Kembalikan view partial untuk edit modal
        return view('kepsek.pengguna.edit', compact('user'))->render();
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Cegah kepsek edit kepsek lain
        if (Auth::user()->role === 'kepsek' && $user->role === 'kepsek' && Auth::id() != $user->id) {
            return response()->json([
                'message' => 'Anda tidak dapat mengubah data Kepala Sekolah lain.'
            ], 403);
        }

        // Cek jumlah kepsek jika role diubah menjadi kepsek
        if ($request->role === 'kepsek' && $user->role !== 'kepsek') {
            $totalKepsek = User::where('role', 'kepsek')->count();
            if ($totalKepsek >= 2) {
                return response()->json([
                    'errors' => ['role' => ['Maksimal hanya 2 Kepala Sekolah yang dapat didaftarkan.']]
                ], 422);
            }
        }

        // Validasi input
        $validator = Validator::make(
            $request->all(),
            [
                'nama' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'role' => 'required|in:kepsek,guru,ortu',
                'password' => 'nullable|string|min:8|confirmed',
                'nik' => 'nullable|string|max:16',
                'no_hp' => 'nullable|string|max:15',
                'alamat' => 'nullable|string',
            ],
            [
                'nama.required' => 'Nama wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar.',
                'password.min' => 'Password minimal 8 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
            ],
        );

        if ($validator->fails()) {
            return response()->json(
                [
                    'errors' => $validator->errors(),
                ],
                422,
            );
        }

        // Siapkan data untuk diupdate
        $data = $request->only(['nama', 'email', 'role', 'nik', 'no_hp', 'alamat']);

        // Jika password diisi, hash dan tambahkan ke data
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json(
            [
                'message' => 'Data pengguna berhasil diperbarui.',
                'user' => $user,
            ],
            200,
        );
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Cegah user menghapus dirinya sendiri
        if (Auth::id() == $user->id) {
            return response()->json([
                'message' => 'Anda tidak dapat menghapus akun Anda sendiri.',
            ], 403);
        }

        // Cegah kepsek hapus kepsek lain
        if (Auth::user()->role === 'kepsek' && $user->role === 'kepsek') {
            return response()->json([
                'message' => 'Anda tidak dapat menghapus akun Kepala Sekolah lain.',
            ], 403);
        }

        // Soft delete
        $user->delete();

        return response()->json(
            [
                'message' => 'Pengguna berhasil dihapus dan dipindahkan ke tempat sampah.',
            ],
            200,
        );
    }
}
