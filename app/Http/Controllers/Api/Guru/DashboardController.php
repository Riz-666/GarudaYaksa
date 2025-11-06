<?php

namespace App\Http\Controllers\Api\Guru;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\KalenderAcara;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Ambil user ID dari middleware
            $userId = $request->attributes->get('auth_user_id');
            $userName = $request->attributes->get('auth_user_name');

            if (!$userId || !$userName) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'User tidak ditemukan',
                    ],
                    401,
                );
            }

            // Tahun untuk chart (default tahun sekarang)
            $year = $request->input('year', date('Y'));

            // ========== STATISTIK ==========
            $totalGallery = Galeri::where('user_id', $userId)->count();
            $totalAcara = KalenderAcara::where('user_id', $userId)->count();

            // ========== CHART DATA (hanya 2 datasets: Gallery & Acara milik user) ==========
            $chartData = $this->getChartData($userId, $year);

            // ========== AKTIVITAS TERBARU ==========
            $recentActivities = $this->getRecentActivities($userId);

            return response()->json(
                [
                    'success' => true,
                    'data' => [
                        'user_name' => $userName,
                        'statistics' => [
                            'total_gallery' => $totalGallery,
                            'total_acara' => $totalAcara,
                        ],
                        'chart_data' => $chartData,
                        'recent_activities' => $recentActivities,
                    ],
                ],
                200,
            );
        } catch (\Exception $e) {
            \Log::error('Error di Dashboard Guru API', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal memuat dashboard: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Ambil data chart per bulan (hanya Gallery & Acara milik user)
     */
    private function getChartData($userId, $year)
    {
        $months = [];
        $galeriData = [];
        $acaraData = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthName = Carbon::create($year, $month, 1)->format('M');
            $months[] = $monthName;

            // Gallery yang dibuat user ini
            $galeriData[] = Galeri::where('user_id', $userId)->whereYear('created_at', $year)->whereMonth('created_at', $month)->count();

            // Acara yang dibuat user ini
            $acaraData[] = KalenderAcara::where('user_id', $userId)->whereYear('created_at', $year)->whereMonth('created_at', $month)->count();
        }

        return [
            'labels' => $months,
            'datasets' => [
                [
                    'label' => 'Gallery Saya',
                    'data' => $galeriData,
                    'color' => '#4e73df', // Biru
                ],
                [
                    'label' => 'Acara Saya',
                    'data' => $acaraData,
                    'color' => '#1cc88a', // Hijau
                ],
            ],
        ];
    }

    /**
     * Ambil aktivitas terbaru:
     * 1. Status gallery user yang baru diubah
     * 2. Semua acara yang baru ditambahkan (dari semua user)
     */
    private function getRecentActivities($userId)
    {
        $allActivities = collect();

        // 1. Gallery user ini yang statusnya berubah
        $galeriAktivitas = Galeri::where('user_id', $userId)
            ->whereIn('status', ['disetujui', 'ditolak', 'revisi'])
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'galeri',
                    'title' => 'Status Gallery Diubah',
                    'description' => "Foto '{$item->judul}' statusnya menjadi '{$item->status}'.",
                    'timestamp' => $item->updated_at,
                    'icon' => 'fa-images',
                    'color' => $item->status === 'disetujui' ? 'success' : ($item->status === 'ditolak' ? 'danger' : 'warning'),
                ];
            });

        // 2. SEMUA acara yang baru ditambahkan
        $kalenderAktivitas = KalenderAcara::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                $creatorName = $item->user ? $item->user->nama : 'Unknown';
                return [
                    'type' => 'kalender',
                    'title' => 'Acara Baru Ditambahkan',
                    'description' => "Acara '{$item->judul_acara}' ditambahkan oleh {$creatorName}.",
                    'timestamp' => $item->created_at,
                    'icon' => 'fa-calendar-days',
                    'color' => 'info',
                ];
            });

        // Gabungkan dan sortir
        $allActivities = $allActivities->merge($galeriAktivitas)->merge($kalenderAktivitas)->sortByDesc('timestamp')->take(5);

        // Format timestamp
        return $allActivities
            ->map(function ($item) {
                $item['time_ago'] = $item['timestamp']->diffForHumans();
                unset($item['timestamp']);
                return $item;
            })
            ->values()
            ->toArray();
    }
}
