<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Models\KalenderAcara;
use App\Models\Testimoni;
use App\Models\Galeri; // Tambahkan model-model lain sesuai kebutuhan
use App\Models\GuruStaff;
use App\Models\Fasilitas;
use App\Models\ProgramUnggulan;
use App\Models\BiayaPendidikan;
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

        // Hitung formulir menunggu (misalnya, status 'diajukan')
        $formulirMenunggu = Pendaftaran::where('status', 'diajukan')->count();

        // Hitung pendaftaran disetujui (misalnya, status 'diterima')
        $pendaftaranDisetujui = Pendaftaran::where('status', 'diterima')->count();

        // Notifikasi baru (7 hari terakhir) - bisa disesuaikan atau dihapus jika tidak digunakan
        $notifikasiBaru = Pendaftaran::whereIn('status', ['diproses', 'diterima'])
            ->where('updated_at', '>', now()->subDays(7))
            ->count();

        // Total pengguna terdaftar
        $totalPengguna = User::count();

        // ============ DATA AKTIVITAS TERBARU ============
        // Kumpulkan query builder untuk berbagai jenis aktivitas
        $pendaftaranQuery = Pendaftaran::select('created_at', DB::raw("'Pendaftaran Baru Diajukan' as activity_type"), DB::raw("CONCAT('Pendaftaran dari ', nama_siswa, ' diajukan.') as description"), 'id as related_id')
            ->where('status', 'diajukan'); // Sesuaikan status jika perlu

        $userQuery = User::select('created_at', DB::raw("'Akun Baru Terdaftar' as activity_type"), DB::raw("CONCAT('Pengguna baru: ', nama, ' terdaftar.') as description"), 'id as related_id');

        $acaraQuery = KalenderAcara::select('created_at', DB::raw("'Acara Baru Ditambahkan' as activity_type"), DB::raw("CONCAT('Acara: ', judul_acara, ' ditambahkan.') as description"), 'id as related_id');

        $testimoniQuery = Testimoni::select('created_at', DB::raw("'Testimoni Baru Ditambahkan' as activity_type"), DB::raw("CONCAT('Testimoni dari ', user_id, ' ditambahkan.') as description"), 'id as related_id'); // Bisa diubah jadi nama user

        $galeriQuery = Galeri::select('created_at', DB::raw("'Galeri Baru Ditambahkan' as activity_type"), DB::raw("CONCAT('Galeri: ', judul, ' ditambahkan.') as description"), 'id as related_id');

        $guruStaffQuery = GuruStaff::select('created_at', DB::raw("'Data Guru/Staff Ditambahkan' as activity_type"), DB::raw("CONCAT('Guru/Staff: ', nama, ' ditambahkan.') as description"), 'id as related_id');

        $fasilitasQuery = Fasilitas::select('created_at', DB::raw("'Fasilitas Baru Ditambahkan' as activity_type"), DB::raw("CONCAT('Fasilitas: ', nama_fasilitas, ' ditambahkan.') as description"), 'id as related_id');

        $programUnggulanQuery = ProgramUnggulan::select('created_at', DB::raw("'Program Unggulan Ditambahkan' as activity_type"), DB::raw("CONCAT('Program: ', nama_program, ' ditambahkan.') as description"), 'id as related_id');

        $biayaPendidikanQuery = BiayaPendidikan::select('created_at', DB::raw("'Biaya Pendidikan Ditambahkan' as activity_type"), DB::raw("CONCAT('Biaya untuk ', program, ' (', jenis_biaya, ') ditambahkan.') as description"), 'id as related_id');

        // Gabungkan semua query menggunakan UNION
        $allActivitiesQuery = $pendaftaranQuery
            ->union($userQuery)
            ->union($acaraQuery)
            ->union($testimoniQuery)
            ->union($galeriQuery)
            ->union($guruStaffQuery)
            ->union($fasilitasQuery)
            ->union($programUnggulanQuery)
            ->union($biayaPendidikanQuery);

        // Ambil hasil gabungan, urutkan berdasarkan created_at terbaru, dan batasi jumlahnya
        $aktivitasTerbaru = DB::table(DB::raw("({$allActivitiesQuery->toSql()}) as combined_activities"))
            ->mergeBindings($allActivitiesQuery->getQuery()) // Gabungkan binding parameters
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Format data aktivitas untuk ditampilkan di view
        $formattedActivities = $aktivitasTerbaru->map(function ($item) {
            return [
                'title' => $item->activity_type,
                'description' => $item->description,
                'timestamp' => Carbon::parse($item->created_at)->diffForHumans(), // Format menjadi "x waktu yang lalu"
            ];
        });

        // Jika kosong
        if ($formattedActivities->isEmpty()) {
            $formattedActivities = collect([
                [
                    'title' => 'Belum Ada Aktivitas Baru',
                    'description' => 'Belum ada aktivitas terbaru yang terjadi.',
                    'timestamp' => 'Baru saja'
                ]
            ]);
        }


        // ============ DATA CHART (REKAP BULANAN) ============
        $chartData = $this->getChartData($selectedYear);

        // Daftar tahun untuk dropdown filter
        $availableYears = $this->getAvailableYears();

        // Kirim semua data ke view
        return view('kepsek.dashboard', compact(
            'formulirMenunggu',
            'pendaftaranDisetujui',
            'notifikasiBaru',
            'totalPengguna',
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
        $pendaftaranData = [];
        $disetujuiData = [];
        $akunBaruData = [];
        $acaraData = [];
        $testimoniData = [];

        // Loop 12 bulan
        for ($month = 1; $month <= 12; $month++) {
            $monthName = Carbon::create($year, $month, 1)->format('M'); // Jan, Feb, Mar...
            $months[] = $monthName;

            // 1. Total Pendaftaran per bulan
            $pendaftaranData[] = Pendaftaran::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count();

            // 2. Pendaftaran Disetujui per bulan
            $disetujuiData[] = Pendaftaran::where('status', 'diterima')
                ->whereYear('updated_at', $year)
                ->whereMonth('updated_at', $month)
                ->count();

            // 3. Akun Baru Terdaftar per bulan
            $akunBaruData[] = User::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count();

            // 4. Acara Dibuat per bulan
            $acaraData[] = KalenderAcara::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count();

            // 5. Testimoni Dibuat per bulan
            $testimoniData[] = Testimoni::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count();
        }

        return [
            'months' => $months,
            'pendaftaran' => $pendaftaranData,
            'disetujui' => $disetujuiData,
            'akunBaru' => $akunBaruData,
            'acara' => $acaraData,
            'testimoni' => $testimoniData,
        ];
    }

    /**
     * Ambil daftar tahun yang tersedia (dari data pendaftaran)
     */
    private function getAvailableYears()
    {
        // Ambil tahun terkecil dan terbesar dari tabel pendaftaran
        $minYear = Pendaftaran::min(DB::raw('YEAR(created_at)'));
        $maxYear = date('Y');

        if (!$minYear) {
            $minYear = $maxYear; // Jika belum ada data, default tahun ini
        }

        $years = [];
        for ($year = $maxYear; $year >= $minYear; $year--) {
            $years[] = $year;
        }

        return $years;
    }

    /**
     * Download Rekap PDF
     */
    public function downloadRekap(Request $request)
    {
        $year = $request->input('year', date('Y'));
        $chartData = $this->getChartData($year);

        // Hitung total per kategori
        $totalPendaftaran = array_sum($chartData['pendaftaran']);
        $totalDisetujui = array_sum($chartData['disetujui']);
        $totalAkunBaru = array_sum($chartData['akunBaru']);
        $totalAcara = array_sum($chartData['acara']);
        $totalTestimoni = array_sum($chartData['testimoni']);

        // Load PDF view
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('kepsek.rekap-statistik-pdf', [
            'year' => $year,
            'chartData' => $chartData,
            'totalPendaftaran' => $totalPendaftaran,
            'totalDisetujui' => $totalDisetujui,
            'totalAkunBaru' => $totalAkunBaru,
            'totalAcara' => $totalAcara,
            'totalTestimoni' => $totalTestimoni,
        ]);

        $pdf->setPaper('A4', 'landscape'); // Landscape karena ada tabel lebar

        return $pdf->download('Rekap_Statistik_' . $year . '.pdf');
    }
}
