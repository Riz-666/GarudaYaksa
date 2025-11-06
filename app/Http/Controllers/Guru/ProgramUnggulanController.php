<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\ProgramUnggulan;
use App\Models\User;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProgramUnggulanController extends Controller
{
    public function index(Request $request)
    {
        $query = ProgramUnggulan::query();

        // Filter berdasarkan nama_program
        if ($request->filled('nama_program')) {
            $query->where('nama_program', $request->nama_program);
        }

        // Pencarian berdasarkan judul
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $programs = $query->latest()->paginate(12);

        $totalKb = ProgramUnggulan::where('nama_program', 'kb')->count();
        $totalTk = ProgramUnggulan::where('nama_program', 'tk')->count();
        $totalEkskul = ProgramUnggulan::where('nama_program', 'ekskul')->count();
        $totalKurikulum = ProgramUnggulan::where('nama_program', 'Kurikulum')->count();

        return view('guru.program-unggulan.index', compact(
            'programs',
            'totalKb',
            'totalTk',
            'totalEkskul',
            'totalKurikulum'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_program' => 'required|in:kb,tk,ekskul,Kurikulum',
            'judul' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['nama_program', 'judul', 'deskripsi']);
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('program-unggulan', 'public');
        }

        ProgramUnggulan::create($data);
        // 🔥 KIRIM FCM KE KEPSEK
        try {
            $fcmService = new FcmService();
            $kepseks = User::where('role', 'kepsek')
                ->whereNotNull('fcm_token')
                ->pluck('fcm_token')
                ->toArray();

            if (!empty($kepseks)) {
                $programText = [
                    'kb' => 'KB',
                    'tk' => 'TK',
                    'ekskul' => 'Ekstrakurikuler',
                    'Kurikulum' => 'Kurikulum'
                ];

                $fcmService->sendToMultipleUsers(
                    $kepseks,
                    'Program Unggulan Baru ⭐',
                    Auth::user()->nama . " menambahkan program {$programText[$request->nama_program]}: {$request->judul}",
                    [
                        'type' => 'program_unggulan_created',
                        'source' => 'web_guru',
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::error('FCM notification gagal (program created): ' . $e->getMessage());
        }

        return response()->json(['message' => 'Program unggulan berhasil ditambahkan.']);
    }

    public function show(ProgramUnggulan $programUnggulan)
    {
        return view('guru.program-unggulan.partials.detail', compact('programUnggulan'));
    }

    public function edit(ProgramUnggulan $programUnggulan)
    {
        return view('guru.program-unggulan.partials.edit', compact('programUnggulan'));
    }

    public function update(Request $request, ProgramUnggulan $programUnggulan)
    {
        $request->validate([
            'nama_program' => 'required|in:kb,tk,ekskul,Kurikulum',
            'judul' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['nama_program', 'judul', 'deskripsi']);
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($programUnggulan->foto) {
                Storage::disk('public')->delete($programUnggulan->foto);
            }
            $data['foto'] = $request->file('foto')->store('program-unggulan', 'public');
        }

        $programUnggulan->update($data);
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
                    'Program Unggulan Diupdate ⭐',
                    Auth::user()->nama . " mengupdate program: {$request->judul}",
                    [
                        'type' => 'program_unggulan_updated',
                        'source' => 'web_guru',
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::error('FCM notification gagal (program updated): ' . $e->getMessage());
        }

        return response()->json(['message' => 'Program unggulan berhasil diperbarui.']);
    }

    public function destroy(ProgramUnggulan $programUnggulan)
    {
        // Simpan judul sebelum dihapus
        $judulProgram = $programUnggulan->judul;

        // Hapus file foto jika ada
        if ($programUnggulan->foto && Storage::disk('public')->exists($programUnggulan->foto)) {
            Storage::disk('public')->delete($programUnggulan->foto);
        }

        // Hapus permanen
        $programUnggulan->forceDelete();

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
                    'Program Unggulan Dihapus 🗑️',
                    Auth::user()->nama . " menghapus program: {$judulProgram}",
                    [
                        'type' => 'program_unggulan_deleted',
                        'source' => 'web_guru',
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::error('FCM notification gagal (program deleted): ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Program unggulan berhasil dihapus permanen.'
        ]);
    }
}
