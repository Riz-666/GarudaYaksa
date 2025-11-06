<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\GuruStaff;
use App\Models\User;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StaffController extends Controller
{
    public function staff(Request $request)
    {
        $query = GuruStaff::query();

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query
                ->where('nama', 'like', "%{$search}%")
                ->orWhere('jabatan', 'like', "%{$search}%")
                ->orWhere('kualifikasi', 'like', "%{$search}%")
                ->orWhere('nip', 'like', "%{$search}%");
        }

        // Filter jabatan (versi fleksibel)
        if ($request->filled('jabatan')) {
            $requestedJabatan = $request->jabatan;

            $query->where(function ($q) use ($requestedJabatan) {
                $q->where('jabatan', $requestedJabatan);

                if (strtolower($requestedJabatan) === 'guru') {
                    $q->orWhere('jabatan', 'LIKE', '%Guru%');
                }
                if (strtolower($requestedJabatan) === 'staf') {
                    $q->orWhere('jabatan', 'LIKE', '%Staf%');
                }
                if (strtolower($requestedJabatan) === 'petugas') {
                    $q->orWhere('jabatan', 'LIKE', '%Petugas%');
                }
            });
        }

        $staff = $query->orderBy('urutan_tampil', 'asc')->orderBy('created_at', 'desc')->paginate(12);

        $totalKepalaSekolah = GuruStaff::where('jabatan', 'Kepala Sekolah')->count();
        $totalGuru = GuruStaff::where('jabatan', 'like', '%Guru%')->count();
        $totalStaff = GuruStaff::where('jabatan', 'not like', '%Guru%')->where('jabatan', '!=', 'Kepala Sekolah')->count();
        $totalSemua = $totalKepalaSekolah + $totalGuru + $totalStaff;

        return view('guru.staff.staff', compact('staff', 'totalKepalaSekolah', 'totalGuru', 'totalStaff', 'totalSemua'));
    }

    public function store(Request $request)
    {
        // VALIDASI: Cek apakah jabatan "Kepala Sekolah" sudah ada
        if ($request->jabatan === 'Kepala Sekolah') {
            $kepalaSekolahExists = GuruStaff::where('jabatan', 'Kepala Sekolah')->first();

            if ($kepalaSekolahExists) {
                return response()->json([
                    'message' => 'Kepala Sekolah sudah ada! Hanya boleh 1 Kepala Sekolah.',
                    'error' => true
                ], 409);
            }
        }

        $request->validate([
            'nama' => 'required|string|max:100',
            'nip' => 'nullable|string|max:50',
            'jabatan' => 'required|string|max:50',
            'kualifikasi' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'urutan_tampil' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['nama', 'nip', 'jabatan', 'kualifikasi', 'deskripsi', 'urutan_tampil']);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = 'staff_' . time() . '_' . Str::slug($request->nama) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('guru_staff', $filename, 'public');
            $data['foto'] = $path;
        }

        GuruStaff::create($data);
        // 🔥 KIRIM FCM KE KEPSEK
        try {
            $fcmService = new FcmService();
            $kepseks = User::where('role', 'kepsek')
                ->whereNotNull('fcm_token')
                ->pluck('fcm_token')
                ->toArray();

            if (!empty($kepseks)) {
                $fcmService->sendToMultipleUsers(
                    $kepseks,
                    'Data Staff Baru 👥',
                    Auth::user()->nama . " menambahkan data: {$request->nama} ({$request->jabatan})",
                    [
                        'type' => 'staff_created',
                        'source' => 'web_guru',
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::error('FCM notification gagal (staff created): ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Data guru/staff berhasil ditambahkan!'
        ]);
    }

    public function show(GuruStaff $guruStaff)
    {
        return view('guru.staff.detail', compact('guruStaff'));
    }

    public function edit(GuruStaff $guruStaff)
    {
        return view('guru.staff.edit', compact('guruStaff'));
    }

    public function update(Request $request, GuruStaff $guruStaff)
    {
        // VALIDASI: Cek apakah user mengubah jabatan menjadi "Kepala Sekolah"
        if ($request->jabatan === 'Kepala Sekolah' && $guruStaff->jabatan !== 'Kepala Sekolah') {
            $kepalaSekolahExists = GuruStaff::where('jabatan', 'Kepala Sekolah')->first();

            if ($kepalaSekolahExists) {
                return response()->json([
                    'message' => 'Kepala Sekolah sudah ada! Hanya boleh 1 Kepala Sekolah.',
                    'error' => true
                ], 409);
            }
        }

        $request->validate([
            'nama' => 'required|string|max:100',
            'nip' => 'nullable|string|max:50',
            'jabatan' => 'required|string|max:50',
            'kualifikasi' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'urutan_tampil' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['nama', 'nip', 'jabatan', 'kualifikasi', 'deskripsi', 'urutan_tampil']);

        if ($request->hasFile('foto')) {
            if ($guruStaff->foto) {
                Storage::disk('public')->delete($guruStaff->foto);
            }

            $file = $request->file('foto');
            $filename = 'staff_' . time() . '_' . Str::slug($request->nama) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('guru_staff', $filename, 'public');
            $data['foto'] = $path;
        }

        $guruStaff->update($data);
        // 🔥 KIRIM FCM KE KEPSEK
        try {
            $fcmService = new FcmService();
            $kepseks = User::where('role', 'kepsek')
                ->whereNotNull('fcm_token')
                ->pluck('fcm_token')
                ->toArray();

            if (!empty($kepseks)) {
                $fcmService->sendToMultipleUsers(
                    $kepseks,
                    'Data Staff Diupdate 👥',
                    Auth::user()->nama . " mengupdate data: {$request->nama}",
                    [
                        'type' => 'staff_updated',
                        'source' => 'web_guru',
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::error('FCM notification gagal (staff updated): ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Data guru/staff berhasil diperbarui!'
        ]);
    }

    public function destroy(GuruStaff $guruStaff)
    {
        // Simpan nama sebelum dihapus
        $namaStaff = $guruStaff->nama;

        if ($guruStaff->foto) {
            $sourcePath = $guruStaff->foto;
            $filename = basename($sourcePath);
            $destinationPath = 'guru_staff/trash/' . $filename;

            $trashDir = dirname(storage_path('app/public/' . $destinationPath));
            if (!is_dir($trashDir)) {
                mkdir($trashDir, 0755, true);
            }

            if (Storage::disk('public')->exists($sourcePath)) {
                Storage::disk('public')->move($sourcePath, $destinationPath);
            }
        }

        $guruStaff->delete();

        // 🔥 KIRIM FCM KE KEPSEK
        try {
            $fcmService = new FcmService();
            $kepseks = User::where('role', 'kepsek')
                ->whereNotNull('fcm_token')
                ->pluck('fcm_token')
                ->toArray();

            if (!empty($kepseks)) {
                $fcmService->sendToMultipleUsers(
                    $kepseks,
                    'Data Staff Dihapus 🗑️',
                    Auth::user()->nama . " menghapus data: {$namaStaff}",
                    [
                        'type' => 'staff_deleted',
                        'source' => 'web_guru',
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::error('FCM notification gagal (staff deleted): ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Data guru/staff berhasil dihapus!'
        ]);
    }
}
