<?php

namespace App\Http\Controllers\Api\Kepsek;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = DB::table('users')
                ->select([
                    'id',
                    'nama',
                    'email',
                    'role',
                    'nik',
                    'no_hp',
                    'alamat',
                    'created_at',
                    'updated_at',
                ])
                ->whereNull('deleted_at');

            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('nik', 'like', "%{$search}%");
                });
            }

            // Filter by role
            if ($request->filled('role')) {
                $query->where('role', $request->role);
            }

            // Sorting
            $sortBy = $request->input('sort_by', 'created_at');
            $sortOrder = $request->input('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Pagination
            $perPage = $request->input('per_page', 15);
            $page = $request->input('page', 1);

            $total = $query->count();
            $lastPage = ceil($total / $perPage);

            $items = $query
                ->offset(($page - 1) * $perPage)
                ->limit($perPage)
                ->get();

            // Statistics
            $statistics = [
                'total' => DB::table('users')->whereNull('deleted_at')->count(),
                'kepsek' => DB::table('users')->whereNull('deleted_at')->where('role', 'kepsek')->count(),
                'guru' => DB::table('users')->whereNull('deleted_at')->where('role', 'guru')->count(),
                'ortu' => DB::table('users')->whereNull('deleted_at')->where('role', 'ortu')->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'users' => $items,
                    'pagination' => [
                        'current_page' => (int) $page,
                        'last_page' => (int) $lastPage,
                        'per_page' => (int) $perPage,
                        'total' => (int) $total,
                    ],
                    'statistics' => $statistics,
                ],
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in PenggunaController@index: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memuat data pengguna.',
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:kepsek,guru,ortu',
            'password' => 'required|string|min:8|confirmed',
            'nik' => 'nullable|string|max:16',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $user = DB::table('users')->insertGetId([
                'nama' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'nik' => $request->nik,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengguna berhasil ditambahkan.',
                'data' => ['id' => $user],
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error in PenggunaController@store: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan pengguna.',
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = DB::table('users')
                ->where('id', $id)
                ->whereNull('deleted_at')
                ->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengguna tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $user,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in PenggunaController@show: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:kepsek,guru,ortu',
            'password' => 'nullable|string|min:8|confirmed',
            'nik' => 'nullable|string|max:16',
            'no_hp' => 'nullable|string|max:15',
            'alamat' => 'nullable|string',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $user = DB::table('users')->where('id', $id)->whereNull('deleted_at')->first();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengguna tidak ditemukan',
                ], 404);
            }

            // Cegah kepsek mengubah dirinya jadi role lain
            if (Auth::id() == $id && $request->role !== 'kepsek') {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak dapat mengubah role akun Anda sendiri.',
                ], 403);
            }

            $data = [
                'nama' => $request->nama,
                'email' => $request->email,
                'role' => $request->role,
                'nik' => $request->nik,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'updated_at' => now(),
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            DB::table('users')->where('id', $id)->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Data pengguna berhasil diperbarui.',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in PenggunaController@update: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui pengguna.',
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            if (Auth::id() == $id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak dapat menghapus akun Anda sendiri.',
                ], 403);
            }

            $user = DB::table('users')->where('id', $id)->whereNull('deleted_at')->first();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengguna tidak ditemukan',
                ], 404);
            }

            DB::table('users')->where('id', $id)->update(['deleted_at' => now()]);

            return response()->json([
                'success' => true,
                'message' => "Pengguna {$user->nama} berhasil dihapus.",
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in PenggunaController@destroy: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pengguna.',
            ], 500);
        }
    }
}
