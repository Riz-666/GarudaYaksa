<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran; // Jika masih digunakan untuk notifikasi
use App\Models\User; // Jika masih digunakan untuk chart
use App\Models\KalenderAcara; // Jika masih digunakan untuk chart
use App\Models\Testimoni; // Jika masih digunakan untuk chart
use App\Models\Galeri; // Tambahkan model Galeri
use App\Models\Fasilitas; // Tambahkan model Fasilitas
use App\Models\ProgramUnggulan; // Tambahkan model ProgramUnggulan
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Ambil tahun dari request atau default tahun sekarang
        $selectedYear = $request->input('year', date('Y'));

        // Hitung jumlah galeri (aktif/soft-deleted tergantung apakah kamu pakai withTrashed)
        // Karena menggunakan soft deletes, count() akan menghitung yang tidak dihapus
        $totalGaleri = Galeri::count(); // atau Galeri::withoutTrashed()->count(); (hasilnya sama)

        // Hitung jumlah fasilitas (aktif/soft-deleted tergantung apakah kamu pakai withTrashed)
        // Karena menggunakan soft deletes, count() akan menghitung yang tidak dihapus
        $totalFasilitas = Fasilitas::count(); // atau Fasilitas::withoutTrashed()->count(); (hasilnya sama)

        // Hitung jumlah program unggulan (aktif/soft-deleted tergantung apakah kamu pakai withTrashed)
        // Karena menggunakan soft deletes, count() akan menghitung yang tidak dihapus
        $totalProgramUnggulan = ProgramUnggulan::count(); // atau ProgramUnggulan::withoutTrashed()->count(); (hasilnya sama)

        // Hitung notifikasi baru
        // Misalnya: notifikasi untuk galeri yang statusnya berubah menjadi 'disetujui', 'ditolak', atau 'revisi' dalam 7 hari terakhir
        $notifikasiBaru = Galeri::whereIn('status', ['disetujui', 'ditolak', 'revisi'])
            ->where('updated_at', '>', now()->subDays(7))
            ->count();

        // Total pengguna terdaftar (Opsional, bisa dihapus jika tidak relevan)
        $totalPengguna = User::count();

        // Ambil aktivitas terbaru berdasarkan galeri yang statusnya berubah (disetujui, ditolak, revisi)
        $aktivitasTerbaru = Galeri::whereIn('status', ['disetujui', 'ditolak', 'revisi'])
            ->orderBy('updated_at', 'desc') // Gunakan updated_at untuk perubahan status
            ->limit(5)
            ->get();

        // Format data aktivitas untuk ditampilkan
        $formattedActivities = $aktivitasTerbaru->map(function ($item) {
            $activity = [];
            $activity['title'] = "Status Galeri Diubah"; // Pesan umum
            // Ambil judul galeri, atau gunakan ID jika tidak ada judul
            $judulGaleri = $item->judul ?? "ID: {$item->id}";
            $activity['description'] = "Foto '{$judulGaleri}' statusnya menjadi '{$item->status}'.";
            $activity['timestamp'] = $item->updated_at->diffForHumans(); // Gunakan updated_at
            return $activity;
        })->take(2); // Ambil 2 saja

        // Jika kosong
        if ($formattedActivities->isEmpty()) {
            $formattedActivities = collect([
                [
                    'title' => 'Belum Ada Aktivitas Galeri',
                    'description' => 'Belum ada perubahan status galeri terbaru.',
                    'timestamp' => 'Baru saja'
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
            'totalPengguna', // Hapus jika tidak digunakan di view
            'formattedActivities',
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
