<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\BiayaPendidikan;
use App\Models\Fasilitas; // Tambahkan model Fasilitas
use App\Models\Galeri; // Tambahkan model Galeri
use App\Models\GuruStaff;
use App\Models\KalenderAcara; // Jika masih digunakan untuk chart
use App\Models\Pendaftaran; // Jika masih digunakan untuk notifikasi
use App\Models\ProgramUnggulan; // Tambahkan model ProgramUnggulan
use App\Models\Testimoni; // Jika masih digunakan untuk chart
use App\Models\User; // Jika masih digunakan untuk chart
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
{
    // Ambil tahun dari request atau default tahun sekarang
    $selectedYear = $request->input('year', date('Y'));

    // Hitung jumlah galeri (aktif/soft-deleted tergantung apakah kamu pakai withTrashed)
    // Karena menggunakan soft deletes, count() akan menghitung yang tidak dihapus
    $totalGaleri = Galeri::count();

    // Hitung jumlah fasilitas (aktif/soft-deleted tergantung apakah kamu pakai withTrashed)
    // Karena menggunakan soft deletes, count() akan menghitung yang tidak dihapus
    $totalFasilitas = Fasilitas::count();

    // Hitung jumlah program unggulan (aktif/soft-deleted tergantung apakah kamu pakai withTrashed)
    // Karena menggunakan soft deletes, count() akan menghitung yang tidak dihapus
    $totalProgramUnggulan = ProgramUnggulan::count();

    // Hitung notifikasi baru
    // Misalnya: notifikasi untuk galeri yang statusnya berubah menjadi 'disetujui', 'ditolak', atau 'revisi' dalam 7 hari terakhir
    $notifikasiBaru = Galeri::whereIn('status', ['disetujui', 'ditolak', 'revisi'])
        ->where('updated_at', '>', now()->subDays(7))
        ->count();

    // Total pengguna terdaftar (Opsional, bisa dihapus jika tidak relevan)
    $totalPengguna = User::count();

    // ============ AKTIVITAS TERBARU DARI BERBAGAI MODEL ============
    $allActivities = collect(); // Inisialisasi koleksi kosong

    // 1. Galeri yang statusnya berubah
    $galeriAktivitas = Galeri::whereIn('status', ['disetujui', 'ditolak', 'revisi'])
        ->orderBy('updated_at', 'desc')
        ->limit(10)
        ->get()
        ->map(function ($item) {
            return [
                'type' => 'galeri',
                'title' => 'Status Galeri Diubah',
                'description' => "Foto '{$item->judul}' statusnya menjadi '{$item->status}'.",
                'timestamp' => $item->updated_at, // Pastikan ini Carbon instance
                'icon' => 'fa-images',
                'color' => $item->status === 'disetujui' ? 'success' : ($item->status === 'ditolak' ? 'danger' : 'warning')
            ];
        })->toArray(); // Konversi ke array segera setelah mapping

    // 2. Biaya Pendidikan baru ditambahkan
    $biayaAktivitas = BiayaPendidikan::orderBy('created_at', 'desc')
        ->limit(10)
        ->get()
        ->map(function ($item) {
            return [
                'type' => 'biaya',
                'title' => 'Biaya Pendidikan Ditambahkan',
                'description' => "Biaya '{$item->jenis_biaya_label}' untuk program {$item->program_label} ditambahkan.",
                'timestamp' => $item->created_at, // Pastikan ini Carbon instance
                'icon' => 'fa-money-bills',
                'color' => 'primary'
            ];
        })->toArray(); // Konversi ke array

    // 3. Fasilitas baru ditambahkan
    $fasilitasAktivitas = Fasilitas::orderBy('created_at', 'desc')
        ->limit(10)
        ->get()
        ->map(function ($item) {
            return [
                'type' => 'fasilitas',
                'title' => 'Fasilitas Ditambahkan',
                'description' => "Fasilitas '{$item->nama_fasilitas}' ditambahkan.",
                'timestamp' => $item->created_at, // Pastikan ini Carbon instance
                'icon' => 'fa-building',
                'color' => 'info'
            ];
        })->toArray(); // Konversi ke array

    // 4. Guru/Staff baru ditambahkan
    $guruStaffAktivitas = GuruStaff::orderBy('created_at', 'desc')
        ->limit(10)
        ->get()
        ->map(function ($item) {
            return [
                'type' => 'guru_staff',
                'title' => 'Guru/Staff Ditambahkan',
                'description' => "{$item->nama} ({$item->jabatan}) ditambahkan.",
                'timestamp' => $item->created_at, // Pastikan ini Carbon instance
                'icon' => 'fa-user-tie',
                'color' => 'secondary'
            ];
        })->toArray(); // Konversi ke array

    // 5. Kalender Acara baru ditambahkan
    $kalenderAktivitas = KalenderAcara::orderBy('created_at', 'desc')
        ->limit(10)
        ->get()
        ->map(function ($item) {
            return [
                'type' => 'kalender',
                'title' => 'Acara Ditambahkan',
                'description' => "Acara '{$item->judul_acara}' dijadwalkan.",
                'timestamp' => $item->created_at, // Pastikan ini Carbon instance
                'icon' => 'fa-calendar-days',
                'color' => 'warning'
            ];
        })->toArray(); // Konversi ke array

    // 6. Program Unggulan baru ditambahkan
    $programAktivitas = ProgramUnggulan::orderBy('created_at', 'desc')
        ->limit(10)
        ->get()
        ->map(function ($item) {
            return [
                'type' => 'program',
                'title' => 'Program Unggulan Ditambahkan',
                'description' => "Program '{$item->judul}' untuk {$item->nama_program} ditambahkan.",
                'timestamp' => $item->created_at, // Pastikan ini Carbon instance
                'icon' => 'fa-star',
                'color' => 'success'
            ];
        })->toArray(); // Konversi ke array

    // Gabungkan semua array aktivitas menjadi satu array besar
    $allActivities = array_merge($galeriAktivitas, $biayaAktivitas, $fasilitasAktivitas, $guruStaffAktivitas, $kalenderAktivitas, $programAktivitas);

    // Sortir array gabungan berdasarkan timestamp (dari terbaru ke terlama)
    // Kita harus mengurutkan array PHP biasa secara manual
    usort($allActivities, function ($a, $b) {
        // Bandingkan Carbon instances secara langsung atau timestamp mereka
        return $b['timestamp']->timestamp <=> $a['timestamp']->timestamp;
    });

    // Ambil 5 aktivitas terbaru saja
    $formattedActivities = array_slice($allActivities, 0, 5);

    // Format waktu untuk tampilan di view
    // Kita lakukan mapping setelah pengurutan dan pengambilan
    $formattedActivities = array_map(function ($item) {
        $item['timestamp_human'] = $item['timestamp']->diffForHumans();
        // Hapus timestamp Carbon jika tidak dibutuhkan di view
        unset($item['timestamp']);
        return $item;
    }, $formattedActivities);

    // Konversi kembali ke Collection jika view Anda mengharapkan Collection
    $formattedActivities = collect($formattedActivities);

    // Jika kosong
    if ($formattedActivities->isEmpty()) {
        $formattedActivities = collect([
            [
                'title' => 'Belum Ada Aktivitas',
                'description' => 'Belum ada aktivitas terbaru.',
                'timestamp_human' => 'Baru saja',
                'icon' => 'fa-info-circle',
                'color' => 'secondary'
            ]
        ]);
    }

    // ============ DATA CHART (REKAP BULANAN) ============
    $chartData = $this->getChartData($selectedYear);

    // Daftar tahun untuk dropdown filter
    $availableYears = $this->getAvailableYears();

    // Kirim semua data ke view
    return view('guru.dashboard', compact(
        'totalGaleri',
        'totalFasilitas',
        'totalProgramUnggulan',
        'notifikasiBaru',
        'totalPengguna',
        'formattedActivities', // Ini sekarang adalah Collection dari array
        'chartData',
        'availableYears',
        'selectedYear'
    ));
}

    /**
     * Ambil data chart per bulan untuk tahun tertentu
     */
    private function getChartData($year)
    {
        $months = [];
        $galeriData = [];
        $fasilitasData = [];
        $programData = [];
        $acaraData = [];
        $testimoniData = [];

        // Loop 12 bulan
        for ($month = 1; $month <= 12; $month++) {
            $monthName = Carbon::create($year, $month, 1)->format('M'); // Jan, Feb, Mar...
            $months[] = $monthName;

            // 1. Total Galeri Baru per bulan (yang tidak dihapus)
            $galeriData[] = Galeri::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count(); // count() menghitung yang tidak soft-deleted

            // 2. Total Fasilitas Ditambah per bulan (yang tidak dihapus)
            $fasilitasData[] = Fasilitas::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count(); // count() menghitung yang tidak soft-deleted

            // 3. Total Program Unggulan Ditambah per bulan (yang tidak dihapus)
            $programData[] = ProgramUnggulan::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count(); // count() menghitung yang tidak soft-deleted

            // 4. Acara Dibuat per bulan (Opsional, bisa dihapus)
            $acaraData[] = KalenderAcara::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count();

            // 5. Testimoni Dibuat per bulan (Opsional, bisa dihapus)
            $testimoniData[] = Testimoni::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count();
        }

        return [
            'months' => $months,
            'galeriBaru' => $galeriData,
            'fasilitasBaru' => $fasilitasData,
            'programUnggulanBaru' => $programData,
            'acara' => $acaraData,
            'testimoni' => $testimoniData,
        ];
    }

    /**
     * Ambil daftar tahun yang tersedia (dari data galeri, atau tabel lain yang relevan)
     * Digunakan untuk filter tahun di dashboard
     */
    private function getAvailableYears()
    {
        // Ambil tahun terkecil dari tabel galeri
        $minYearGaleri = Galeri::min(DB::raw('YEAR(created_at)'));
        $minYearFasilitas = Fasilitas::min(DB::raw('YEAR(created_at)'));
        $minYearProgram = ProgramUnggulan::min(DB::raw('YEAR(created_at)'));

        // Kumpulkan tahun yang tidak null
        $yearArray = array_filter([
            $minYearGaleri,
            $minYearFasilitas,
            $minYearProgram
        ], function($year) {
            return $year !== null;
        });

        // Jika ada data, ambil yang terkecil. Jika tidak ada, default ke tahun ini
        $minYear = !empty($yearArray) ? min($yearArray) : date('Y');
        $maxYear = date('Y');

        $years = [];
        for ($year = $maxYear; $year >= $minYear; $year--) {
            $years[] = $year;
        }

        return $years;
    }

    /**
     * Download Rekap PDF (Sesuaikan logika jika diperlukan)
     */
    public function downloadRekap(Request $request)
    {
        $year = $request->input('year', date('Y'));
        $chartData = $this->getChartData($year);

        // Hitung total per kategori
        $totalGaleriBaru = array_sum($chartData['galeriBaru']);
        $totalFasilitasBaru = array_sum($chartData['fasilitasBaru']);
        $totalProgramUnggulanBaru = array_sum($chartData['programUnggulanBaru']);
        $totalAcara = array_sum($chartData['acara']);
        $totalTestimoni = array_sum($chartData['testimoni']);

        // Load PDF view - Pastikan view 'guru.rekap-statistik-pdf' sudah ada atau ganti path
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('guru.rekap-statistik-pdf', [
            'year' => $year,
            'chartData' => $chartData,
            'totalGaleriBaru' => $totalGaleriBaru,
            'totalFasilitasBaru' => $totalFasilitasBaru,
            'totalProgramUnggulanBaru' => $totalProgramUnggulanBaru,
            'totalAcara' => $totalAcara,
            'totalTestimoni' => $totalTestimoni,
        ]);

        $pdf->setPaper('A4', 'landscape'); // Landscape karena ada tabel lebar

        return $pdf->download('Rekap_Statistik_Guru_' . $year . '.pdf');
    }
}
