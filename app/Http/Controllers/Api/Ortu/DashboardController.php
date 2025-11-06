<?php

namespace App\Http\Controllers\Api\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    /**
     * Dashboard utama dengan statistik dan aktivitas
     */
    public function index(Request $request)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');

            // Statistik
            $statistics = $this->getStatisticsData($userId);

            // Aktivitas terbaru (2 item)
            $recentActivities = $this->getRecentActivitiesData($userId, 2);

            // Status pendaftaran (pendaftaran terbaru)
            $latestPendaftaran = Pendaftaran::where('user_id', $userId)
                ->orderBy('created_at', 'desc')
                ->first();

            $registrationStatus = [
                'has_registration' => $latestPendaftaran !== null,
                'status' => $latestPendaftaran ? $latestPendaftaran->status : 'belum_daftar',
                'status_badge' => $latestPendaftaran ? $this->getStatusBadge($latestPendaftaran->status) : 'Belum Mendaftar',
                'student_name' => $latestPendaftaran ? $latestPendaftaran->nama_siswa : null,
                'registration_number' => $latestPendaftaran ? $latestPendaftaran->no_pendaftaran : null,
                'program' => $latestPendaftaran ? $this->getProgramName($latestPendaftaran->program) : null,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Dashboard data retrieved successfully',
                'data' => [
                    'statistics' => $statistics,
                    'registration_status' => $registrationStatus,
                    'recent_activities' => $recentActivities,
                    'info' => [
                        'registration_period' => 'Januari - Desember 2025',
                        'registration_fee' => 'Gratis',
                        'minimum_age' => 'TK: 4 tahun, KB: 2 tahun',
                    ],
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Dashboard Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve dashboard data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get statistics only
     */
    public function getStatistics(Request $request)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');
            $statistics = $this->getStatisticsData($userId);

            return response()->json([
                'success' => true,
                'data' => $statistics,
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Get Statistics Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve statistics',
            ], 500);
        }
    }

    /**
     * Get recent activities only
     */
    public function getRecentActivities(Request $request)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');
            $limit = $request->query('limit', 5);

            $activities = $this->getRecentActivitiesData($userId, $limit);

            return response()->json([
                'success' => true,
                'data' => $activities,
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Get Recent Activities Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve recent activities',
            ], 500);
        }
    }

    // ========== PRIVATE METHODS ==========

    private function getStatisticsData($userId)
    {
        // Total pendaftaran
        $totalPendaftaran = Pendaftaran::where('user_id', $userId)->count();

        // Formulir menunggu (diajukan)
        $formulirMenunggu = Pendaftaran::where('user_id', $userId)
            ->where('status', 'diajukan')
            ->count();

        // Sedang diproses
        $sedangDiproses = Pendaftaran::where('user_id', $userId)
            ->where('status', 'diproses')
            ->count();

        // Pendaftaran disetujui/diterima
        $pendaftaranDiterima = Pendaftaran::where('user_id', $userId)
            ->where('status', 'diterima')
            ->count();

        // Notifikasi baru (pendaftaran yang di-update dalam 7 hari terakhir dengan status diproses/diterima/ditolak)
        $notifikasiBaru = Pendaftaran::where('user_id', $userId)
            ->whereIn('status', ['diproses', 'diterima', 'ditolak'])
            ->where('updated_at', '>', now()->subDays(7))
            ->count();

        return [
            'total_pendaftaran' => $totalPendaftaran,
            'formulir_menunggu' => $formulirMenunggu,
            'sedang_diproses' => $sedangDiproses,
            'pendaftaran_diterima' => $pendaftaranDiterima,
            'notifikasi_baru' => $notifikasiBaru,
        ];
    }

    private function getRecentActivitiesData($userId, $limit = 5)
    {
        $pendaftaranList = Pendaftaran::where('user_id', $userId)
            ->orderBy('updated_at', 'desc')
            ->limit($limit)
            ->get();

        if ($pendaftaranList->isEmpty()) {
            return [
                [
                    'id' => null,
                    'title' => 'Belum Ada Aktivitas',
                    'description' => 'Anda belum memiliki aktivitas pendaftaran.',
                    'timestamp' => 'Baru saja',
                    'icon' => 'info',
                    'color' => 'blue',
                ]
            ];
        }

        return $pendaftaranList->map(function ($item) {
            $activity = $this->determineActivityType($item);
            $activity['id'] = $item->id;
            $activity['timestamp'] = $item->updated_at->diffForHumans();

            return $activity;
        })->toArray();
    }

    private function determineActivityType($pendaftaran)
    {
        $status = $pendaftaran->status;
        $namaSiswa = $pendaftaran->nama_siswa;

        switch ($status) {
            case 'diajukan':
                return [
                    'title' => 'Pendaftaran Diajukan',
                    'description' => "Formulir pendaftaran untuk {$namaSiswa} telah diajukan dan menunggu verifikasi.",
                    'icon' => 'pending',
                    'color' => 'warning',
                ];

            case 'diproses':
                return [
                    'title' => 'Sedang Diproses',
                    'description' => "Pendaftaran untuk {$namaSiswa} sedang dalam proses verifikasi.",
                    'icon' => 'hourglass',
                    'color' => 'info',
                ];

            case 'diterima':
                return [
                    'title' => 'Pendaftaran Diterima',
                    'description' => "Selamat! Pendaftaran untuk {$namaSiswa} telah diterima.",
                    'icon' => 'check_circle',
                    'color' => 'success',
                ];

            case 'ditolak':
                return [
                    'title' => 'Pendaftaran Ditolak',
                    'description' => "Pendaftaran untuk {$namaSiswa} tidak dapat diproses. Silakan hubungi admin.",
                    'icon' => 'cancel',
                    'color' => 'error',
                ];

            default:
                return [
                    'title' => 'Pendaftaran Dibuat',
                    'description' => "Formulir pendaftaran untuk {$namaSiswa} berhasil dibuat.",
                    'icon' => 'assignment',
                    'color' => 'blue',
                ];
        }
    }

    private function getStatusBadge($status)
    {
        switch ($status) {
            case 'diajukan': return 'Diajukan';
            case 'diproses': return 'Sedang Diproses';
            case 'diterima': return 'Diterima';
            case 'ditolak': return 'Ditolak';
            default: return 'Unknown';
        }
    }

    private function getProgramName($program)
    {
        switch ($program) {
            case 'kb_a': return 'KB A (2-3 Tahun)';
            case 'kb_b': return 'KB B (3-4 Tahun)';
            case 'tk_a': return 'TK A (4-5 Tahun)';
            case 'tk_b': return 'TK B (5-6 Tahun)';
            default: return '-';
        }
    }
}
