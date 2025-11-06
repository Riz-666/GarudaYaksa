<?php

namespace App\Http\Controllers\Api\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Models\KalenderAcara;
use App\Models\Testimoni;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Get dashboard data
     */
    public function index(Request $request)
    {
        try {
            $selectedYear = $request->input('year', date('Y'));

            // Statistik Card
            $statistics = [
                'formulir_menunggu' => Pendaftaran::where('status', 'diajukan')->count(),
                'pendaftaran_disetujui' => Pendaftaran::where('status', 'diterima')->count(),
                'notifikasi_baru' => Pendaftaran::whereIn('status', ['diproses', 'diterima'])
                    ->where('updated_at', '>', now()->subDays(7))
                    ->count(),
                'total_pengguna' => User::count(),
            ];

            // Aktivitas Terbaru (5 terakhir)
            $recentActivities = $this->getRecentActivities();

            // Data Chart (rekap bulanan)
            $chartData = $this->getChartData($selectedYear);

            // Available years untuk filter
            $availableYears = $this->getAvailableYears();

            return response()->json(
                [
                    'success' => true,
                    'data' => [
                        'statistics' => $statistics,
                        'recent_activities' => $recentActivities,
                        'chart_data' => $chartData,
                        'available_years' => $availableYears,
                        'selected_year' => $selectedYear,
                    ],
                ],
                200,
            );
        } catch (\Exception $e) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat memuat dashboard',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Get statistics only (untuk quick refresh)
     */
    public function getStatistics(Request $request)
    {
        try {
            $year = $request->input('year', date('Y'));

            $months = [];
            $pendaftaranData = [];
            $disetujuiData = [];
            $akunBaruData = [];
            $acaraData = [];
            $testimoniData = [];

            // Loop 12 bulan
            for ($month = 1; $month <= 12; $month++) {
                $monthName = \Carbon\Carbon::create($year, $month, 1)->format('M');
                $months[] = $monthName;

                // Total Pendaftaran per bulan
                $pendaftaranData[] = \App\Models\Pendaftaran::whereYear('created_at', $year)->whereMonth('created_at', $month)->count();

                // Pendaftaran Disetujui per bulan
                $disetujuiData[] = \App\Models\Pendaftaran::where('status', 'diterima')->whereYear('updated_at', $year)->whereMonth('updated_at', $month)->count();

                // Akun Baru per bulan
                $akunBaruData[] = \App\Models\User::whereYear('created_at', $year)->whereMonth('created_at', $month)->count();

                // Acara per bulan
                $acaraData[] = \App\Models\KalenderAcara::whereYear('created_at', $year)->whereMonth('created_at', $month)->count();

                // Testimoni per bulan
                $testimoniData[] = \App\Models\Testimoni::whereYear('created_at', $year)->whereMonth('created_at', $month)->count();
            }

            // Available years
            $minYear = \App\Models\Pendaftaran::min(DB::raw('YEAR(created_at)'));
            $maxYear = date('Y');
            if (!$minYear) {
                $minYear = $maxYear;
            }

            $availableYears = [];
            for ($y = $maxYear; $y >= $minYear; $y--) {
                $availableYears[] = $y;
            }

            return response()->json(
                [
                    'success' => true,
                    'data' => [
                        'chartData' => [
                            'months' => $months,
                            'pendaftaran' => $pendaftaranData,
                            'disetujui' => $disetujuiData,
                            'akunBaru' => $akunBaruData,
                            'acara' => $acaraData,
                            'testimoni' => $testimoniData,
                        ],
                        'availableYears' => $availableYears,
                        'selectedYear' => (int) $year,
                        'summary' => [
                            'total_pendaftaran' => array_sum($pendaftaranData),
                            'total_disetujui' => array_sum($disetujuiData),
                            'total_akun_baru' => array_sum($akunBaruData),
                            'total_acara' => array_sum($acaraData),
                            'total_testimoni' => array_sum($testimoniData),
                        ],
                    ],
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error in DashboardController@getStatistics: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal memuat statistik',
                ],
                500,
            );
        }
    }

    /**
     * Get recent activities
     */
    private function getRecentActivities()
    {
        $pendaftaranQuery = Pendaftaran::select('created_at', DB::raw("'Pendaftaran Baru' as type"), DB::raw("CONCAT('Pendaftaran dari ', nama_siswa) as description"))->where('status', 'diajukan');

        $userQuery = User::select('created_at', DB::raw("'Akun Baru' as type"), DB::raw("CONCAT('Pengguna: ', nama) as description"))->where('role', 'ortu'); // Hanya ortu yang baru register

        $acaraQuery = KalenderAcara::select('created_at', DB::raw("'Acara Baru' as type"), DB::raw("CONCAT('Acara: ', judul_acara) as description"));

        $allActivitiesQuery = $pendaftaranQuery->union($userQuery)->union($acaraQuery);

        $activities = DB::table(DB::raw("({$allActivitiesQuery->toSql()}) as combined"))
            ->mergeBindings($allActivitiesQuery->getQuery())
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return $activities->map(function ($item) {
            return [
                'type' => $item->type,
                'description' => $item->description,
                'time_ago' => Carbon::parse($item->created_at)->diffForHumans(),
                'created_at' => $item->created_at,
            ];
        });
    }

    /**
     * Get chart data per bulan
     */
    private function getChartData($year)
    {
        $months = [];
        $pendaftaran = [];
        $disetujui = [];
        $akunBaru = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthName = Carbon::create($year, $month, 1)->format('M');
            $months[] = $monthName;

            $pendaftaran[] = Pendaftaran::whereYear('created_at', $year)->whereMonth('created_at', $month)->count();

            $disetujui[] = Pendaftaran::where('status', 'diterima')->whereYear('updated_at', $year)->whereMonth('updated_at', $month)->count();

            $akunBaru[] = User::whereYear('created_at', $year)->whereMonth('created_at', $month)->count();
        }

        return [
            'months' => $months,
            'pendaftaran' => $pendaftaran,
            'disetujui' => $disetujui,
            'akun_baru' => $akunBaru,
        ];
    }

    /**
     * Get available years
     */
    private function getAvailableYears()
    {
        $minYear = Pendaftaran::min(DB::raw('YEAR(created_at)'));
        $maxYear = date('Y');

        if (!$minYear) {
            $minYear = $maxYear;
        }

        $years = [];
        for ($year = $maxYear; $year >= $minYear; $year--) {
            $years[] = $year;
        }

        return $years;
    }
}
