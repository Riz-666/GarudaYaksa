<?php

namespace App\Http\Controllers;

use App\Models\BiayaPendidikan;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class BiayaPendidikanController extends Controller
{
    /**
     * Display biaya pendidikan page.
     */
    public function index()
    {
        $siteSetting = SiteSetting::first();

        // Ambil semua data biaya pendidikan
        $biayaData = BiayaPendidikan::orderBy('program', 'asc')
            ->orderBy('jenis_biaya', 'asc')
            ->get();

        // Labels untuk jenis biaya
        $labels = [
            'uang_pangkal' => 'Uang Pangkal',
            'SPP' => 'SPP (Sumbangan Pembinaan Pendidikan)',
            'seragam' => 'Seragam Sekolah',
            'buku' => 'Buku & Alat Tulis',
            'kegiatan' => 'Kegiatan Ekstrakurikuler'
        ];

        // Descriptions untuk jenis biaya
        $descriptions = [
            'uang_pangkal' => 'Pembayaran satu kali di awal tahun ajaran',
            'SPP' => 'Pembayaran bulanan selama satu tahun',
            'seragam' => 'Seragam lengkap (harian, olahraga, batik)',
            'buku' => 'Paket buku pelajaran dan alat tulis',
            'kegiatan' => 'Biaya kegiatan tahunan & ekstrakurikuler'
        ];

        // Icons untuk jenis biaya
        $icons = [
            'uang_pangkal' => 'wallet',
            'SPP' => 'money-bill-wave',
            'seragam' => 'tshirt',
            'buku' => 'book',
            'kegiatan' => 'running'
        ];

        return view('biaya.index', compact(
            'siteSetting',
            'biayaData',
            'labels',
            'descriptions',
            'icons'
        ));
    }

    /**
     * Get biaya by program (for AJAX).
     */
    public function getByProgram(Request $request)
    {
        $program = $request->program;

        $biaya = BiayaPendidikan::where('program', $program)
            ->orderBy('jenis_biaya', 'asc')
            ->get();

        $total = $biaya->sum('nominal');

        return response()->json([
            'success' => true,
            'biaya' => $biaya,
            'total' => $total,
            'total_formatted' => 'Rp ' . number_format($total, 0, ',', '.')
        ]);
    }

    /**
     * Get all biaya summary.
     */
    public function summary()
    {
        $summary = [
            'kb' => [
                'program' => 'KB',
                'biaya' => BiayaPendidikan::where('program', 'kb')->get(),
                'total' => BiayaPendidikan::where('program', 'kb')->sum('nominal')
            ],
            'tk_a' => [
                'program' => 'TK A',
                'biaya' => BiayaPendidikan::where('program', 'tk_a')->get(),
                'total' => BiayaPendidikan::where('program', 'tk_a')->sum('nominal')
            ],
            'tk_b' => [
                'program' => 'TK B',
                'biaya' => BiayaPendidikan::where('program', 'tk_b')->get(),
                'total' => BiayaPendidikan::where('program', 'tk_b')->sum('nominal')
            ]
        ];

        return response()->json([
            'success' => true,
            'summary' => $summary
        ]);
    }

    /**
     * Compare biaya between programs.
     */
    public function compare()
    {
        $siteSetting = SiteSetting::first();

        // Group biaya by jenis_biaya for comparison
        $comparison = [];
        $jenisBiaya = ['uang_pangkal', 'SPP', 'seragam', 'buku', 'kegiatan'];

        foreach ($jenisBiaya as $jenis) {
            $comparison[$jenis] = [
                'kb' => BiayaPendidikan::where('program', 'kb')
                    ->where('jenis_biaya', $jenis)
                    ->first()?->nominal ?? 0,
                'tk_a' => BiayaPendidikan::where('program', 'tk_a')
                    ->where('jenis_biaya', $jenis)
                    ->first()?->nominal ?? 0,
                'tk_b' => BiayaPendidikan::where('program', 'tk_b')
                    ->where('jenis_biaya', $jenis)
                    ->first()?->nominal ?? 0,
            ];
        }

        // Calculate totals
        $totals = [
            'kb' => BiayaPendidikan::where('program', 'kb')->sum('nominal'),
            'tk_a' => BiayaPendidikan::where('program', 'tk_a')->sum('nominal'),
            'tk_b' => BiayaPendidikan::where('program', 'tk_b')->sum('nominal'),
        ];

        return view('biaya.compare', compact('siteSetting', 'comparison', 'totals'));
    }

    /**
     * Calculate payment plan (for installment calculator).
     */
    public function calculatePayment(Request $request)
    {
        $program = $request->program;
        $months = $request->months ?? 12;

        $total = BiayaPendidikan::where('program', $program)->sum('nominal');

        // Uang pangkal (dibayar di awal)
        $uangPangkal = BiayaPendidikan::where('program', $program)
            ->where('jenis_biaya', 'uang_pangkal')
            ->first()?->nominal ?? 0;

        // Sisanya bisa dicicil
        $sisaBiaya = $total - $uangPangkal;
        $cicilanPerBulan = $sisaBiaya / $months;

        return response()->json([
            'success' => true,
            'total' => $total,
            'uang_pangkal' => $uangPangkal,
            'sisa_biaya' => $sisaBiaya,
            'cicilan_per_bulan' => $cicilanPerBulan,
            'months' => $months,
            'formatted' => [
                'total' => 'Rp ' . number_format($total, 0, ',', '.'),
                'uang_pangkal' => 'Rp ' . number_format($uangPangkal, 0, ',', '.'),
                'sisa_biaya' => 'Rp ' . number_format($sisaBiaya, 0, ',', '.'),
                'cicilan_per_bulan' => 'Rp ' . number_format($cicilanPerBulan, 0, ',', '.')
            ]
        ]);
    }

    /**
     * Get statistics for admin dashboard.
     */
    public function statistics()
    {
        $stats = [
            'total_biaya' => [
                'kb' => BiayaPendidikan::where('program', 'kb')->sum('nominal'),
                'tk_a' => BiayaPendidikan::where('program', 'tk_a')->sum('nominal'),
                'tk_b' => BiayaPendidikan::where('program', 'tk_b')->sum('nominal'),
            ],
            'average' => [
                'kb' => BiayaPendidikan::where('program', 'kb')->avg('nominal'),
                'tk_a' => BiayaPendidikan::where('program', 'tk_a')->avg('nominal'),
                'tk_b' => BiayaPendidikan::where('program', 'tk_b')->avg('nominal'),
            ],
            'count' => [
                'kb' => BiayaPendidikan::where('program', 'kb')->count(),
                'tk_a' => BiayaPendidikan::where('program', 'tk_a')->count(),
                'tk_b' => BiayaPendidikan::where('program', 'tk_b')->count(),
            ]
        ];

        return response()->json([
            'success' => true,
            'statistics' => $stats
        ]);
    }
}
