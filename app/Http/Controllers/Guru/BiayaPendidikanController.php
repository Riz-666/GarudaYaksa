<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\BiayaPendidikan;
use App\Models\User;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BiayaPendidikanController extends Controller
{
    public function index()
    {
        $biayas = BiayaPendidikan::all(); // DataTable akan handle tampilan

        $totalKb = BiayaPendidikan::where('program', 'kb')->count();
        $totalTkA = BiayaPendidikan::where('program', 'tk_a')->count();
        $totalTkB = BiayaPendidikan::where('program', 'tk_b')->count();
        $totalBiaya = $biayas->count();

        return view('guru.biaya-pendidikan.index', compact(
            'biayas',
            'totalKb',
            'totalTkA',
            'totalTkB',
            'totalBiaya'
        ));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'program' => 'required|in:kb,tk_a,tk_b',
            'jenis_biaya' => 'required|in:uang_pangkal,SPP,seragam,buku,kegiatan',
            'nominal' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        BiayaPendidikan::create($request->only(['program', 'jenis_biaya', 'nominal']));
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
                    'tk_a' => 'TK A',
                    'tk_b' => 'TK B'
                ];

                $jenisBiayaText = [
                    'uang_pangkal' => 'Uang Pangkal',
                    'SPP' => 'SPP',
                    'seragam' => 'Seragam',
                    'buku' => 'Buku',
                    'kegiatan' => 'Kegiatan'
                ];

                $fcmService->sendToMultipleUsers(
                    $kepseks,
                    'Biaya Pendidikan Baru 💰',
                    Auth::user()->nama . " menambahkan {$jenisBiayaText[$request->jenis_biaya]} untuk {$programText[$request->program]}",
                    [
                        'type' => 'biaya_pendidikan_created',
                        'source' => 'web_guru',
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::error('FCM notification gagal (biaya created): ' . $e->getMessage());
        }

        return response()->json(['message' => 'Biaya pendidikan berhasil ditambahkan.']);
    }

    public function edit(BiayaPendidikan $biayaPendidikan)
    {
        return response()->json($biayaPendidikan);
    }

    public function update(Request $request, BiayaPendidikan $biayaPendidikan)
    {
        $validator = Validator::make($request->all(), [
            'program' => 'required|in:kb,tk_a,tk_b',
            'jenis_biaya' => 'required|in:uang_pangkal,SPP,seragam,buku,kegiatan',
            'nominal' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $biayaPendidikan->update($request->only(['program', 'jenis_biaya', 'nominal']));

        // 🔥 KIRIM FCM KE KEPSEK
        try {
            $fcmService = new FcmService();
            $kepseks = User::where('role', 'kepsek')
                ->whereNotNull('fcm_token')
                ->pluck('fcm_token')
                ->toArray();

            if (!empty($kepseks)) {
                $jenisBiayaText = [
                    'uang_pangkal' => 'Uang Pangkal',
                    'SPP' => 'SPP',
                    'seragam' => 'Seragam',
                    'buku' => 'Buku',
                    'kegiatan' => 'Kegiatan'
                ];

                $fcmService->sendToMultipleUsers(
                    $kepseks,
                    'Biaya Pendidikan Diupdate 💰',
                    Auth::user()->nama . " mengupdate {$jenisBiayaText[$request->jenis_biaya]}",
                    [
                        'type' => 'biaya_pendidikan_updated',
                        'source' => 'web_guru',
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::error('FCM notification gagal (biaya updated): ' . $e->getMessage());
        }

        return response()->json(['message' => 'Biaya pendidikan berhasil diperbarui.']);
    }

    public function destroy(BiayaPendidikan $biayaPendidikan)
    {
        // Simpan data sebelum dihapus untuk notifikasi
        $jenisBiaya = $biayaPendidikan->jenis_biaya;
        $program = $biayaPendidikan->program;

        // Hapus permanen
        $biayaPendidikan->forceDelete();

        // 🔥 KIRIM FCM KE KEPSEK
        try {
            $fcmService = new FcmService();
            $kepseks = User::where('role', 'kepsek')
                ->whereNotNull('fcm_token')
                ->pluck('fcm_token')
                ->toArray();

            if (!empty($kepseks)) {
                $jenisBiayaText = [
                    'uang_pangkal' => 'Uang Pangkal',
                    'SPP' => 'SPP',
                    'seragam' => 'Seragam',
                    'buku' => 'Buku',
                    'kegiatan' => 'Kegiatan'
                ];

                $fcmService->sendToMultipleUsers(
                    $kepseks,
                    'Biaya Pendidikan Dihapus 🗑️',
                    Auth::user()->nama . " menghapus {$jenisBiayaText[$jenisBiaya]}",
                    [
                        'type' => 'biaya_pendidikan_deleted',
                        'source' => 'web_guru',
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::error('FCM notification gagal (biaya deleted): ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Biaya pendidikan berhasil dihapus permanen.'
        ]);
    }
}
