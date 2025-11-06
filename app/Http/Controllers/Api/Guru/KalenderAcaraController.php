<?php

namespace App\Http\Controllers\Api\Guru;

use \Notification;
use App\Http\Controllers\Controller;
use App\Models\KalenderAcara;
use App\Models\User;
use App\Notifications\KalenderAcaraCreatedNotification;
use App\Services\FcmService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class KalenderAcaraController extends Controller
{
    /**
     * Display a listing of the resource.
     * API endpoint: GET /api/guru/kalender-acara
     */
    public function index(Request $request)
    {
        try {
            $search = $request->get('search');
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 9);

            $query = KalenderAcara::with('user'); // Include user details

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul_acara', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%");
                });
            }

            if ($startDate && $endDate) {
                $query->whereBetween('tanggal_mulai', [$startDate, $endDate]);
            }

            // Paginate untuk setiap kategori
            $acaraList = $query->orderBy('tanggal_mulai', 'asc')->paginate($limit, ['*'], 'all');
            $acaraAkanDatang = (clone $query)->upcoming()->paginate($limit, ['*'], 'upcoming');
            $acaraTerbaru = (clone $query)->orderBy('created_at', 'desc')->paginate($limit, ['*'], 'terbaru');
            $acaraTerdahulu = (clone $query)->past()->paginate($limit, ['*'], 'past');

            $response = [
                'success' => true,
                'data' => [
                    'acara_list' => [
                        'data' => $acaraList->items(),
                        'meta' => [
                            'current_page' => $acaraList->currentPage(),
                            'last_page' => $acaraList->lastPage(),
                            'per_page' => $acaraList->perPage(),
                            'total' => $acaraList->total(),
                        ],
                    ],
                    'acara_akan_datang' => [
                        'data' => $acaraAkanDatang->items(),
                        'meta' => [
                            'current_page' => $acaraAkanDatang->currentPage(),
                            'last_page' => $acaraAkanDatang->lastPage(),
                            'per_page' => $acaraAkanDatang->perPage(),
                            'total' => $acaraAkanDatang->total(),
                        ],
                    ],
                    'acara_terbaru' => [
                        'data' => $acaraTerbaru->items(),
                        'meta' => [
                            'current_page' => $acaraTerbaru->currentPage(),
                            'last_page' => $acaraTerbaru->lastPage(),
                            'per_page' => $acaraTerbaru->perPage(),
                            'total' => $acaraTerbaru->total(),
                        ],
                    ],
                    'acara_terdahulu' => [
                        'data' => $acaraTerdahulu->items(),
                        'meta' => [
                            'current_page' => $acaraTerdahulu->currentPage(),
                            'last_page' => $acaraTerdahulu->lastPage(),
                            'per_page' => $acaraTerdahulu->perPage(),
                            'total' => $acaraTerdahulu->total(),
                        ],
                    ],
                ],
            ];

            return response()->json($response, 200);
        } catch (\Exception $e) {
            Log::error('Error di index API Kalender Acara (Guru)', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal memuat data kalender acara: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Store a newly created resource in storage.
     * API endpoint: POST /api/guru/kalender-acara
     */
    public function store(Request $request)
    {
        try {
            // Ambil user_id dari auth
            $userId = $request->attributes->get('auth_user_id');

            if (!$userId) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'User tidak ditemukan.',
                    ],
                    401,
                );
            }

            $validator = Validator::make($request->all(), [
                'judul_acara' => 'required|string|max:150',
                'deskripsi' => 'nullable|string',
                'lokasi' => 'required|string',
                'tanggal_mulai' => 'required|date|before_or_equal:tanggal_selesai',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
                'warna_label' => 'required|string|max:7',
            ]);

            if ($validator->fails()) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Validasi gagal.',
                        'errors' => $validator->errors(),
                    ],
                    422,
                );
            }

            $acara = new KalenderAcara();
            $acara->user_id = $userId; // Set user_id dari auth
            $acara->judul_acara = $request->judul_acara;
            $acara->deskripsi = $request->deskripsi;
            $acara->lokasi = $request->lokasi;
            $acara->tanggal_mulai = $request->tanggal_mulai;
            $acara->tanggal_selesai = $request->tanggal_selesai;
            $acara->warna_label = $request->warna_label;
            $acara->save();

            // Kirim notifikasi ke orang tua
            try {
                $fcmService = new FcmService();
                $ortus = \App\Models\User::where('role', 'ortu')->whereNotNull('fcm_token')->pluck('fcm_token')->toArray();

                if (!empty($ortus)) {
                    $fcmService->sendToMultipleUsers($ortus, 'Acara Baru!', "Ada acara baru: {$acara->judul_acara}", [
                        'type' => 'kalender_acara',
                        'acara_id' => (string) $acara->id,
                        'action' => 'new',
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('Notifikasi FCM gagal: ' . $e->getMessage());
            }

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Acara berhasil ditambahkan.',
                    'data' => $acara,
                ],
                201,
            );
        } catch (\Exception $e) {
            Log::error('Error saat membuat acara (Guru API)', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Display the specified resource.
     * API endpoint: GET /api/guru/kalender-acara/{id}
     */
    public function show($id)
    {
        try {
            $kalender_acara = KalenderAcara::with('user')->findOrFail($id);

            return response()->json(
                [
                    'success' => true,
                    'data' => $kalender_acara,
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error di show API Kalender Acara (Guru)', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'id' => $id,
            ]);

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal memuat detail acara: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Update the specified resource in storage.
     * API endpoint: PUT/PATCH /api/guru/kalender-acara/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');

            if (!$userId) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'User tidak ditemukan.',
                    ],
                    401,
                );
            }

            $acara = KalenderAcara::findOrFail($id);

            // Cek apakah acara milik user yang login
            if ($acara->user_id != $userId) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Anda tidak memiliki akses untuk mengubah acara ini.',
                    ],
                    403,
                );
            }

            $validator = Validator::make($request->all(), [
                'judul_acara' => 'required|string|max:150',
                'deskripsi' => 'nullable|string',
                'lokasi' => 'required|string',
                'tanggal_mulai' => 'required|date|before_or_equal:tanggal_selesai',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
                'warna_label' => 'required|string|max:7',
            ]);

            if ($validator->fails()) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Validasi gagal.',
                        'errors' => $validator->errors(),
                    ],
                    422,
                );
            }

            $acara->judul_acara = $request->judul_acara;
            $acara->deskripsi = $request->deskripsi;
            $acara->lokasi = $request->lokasi;
            $acara->tanggal_mulai = $request->tanggal_mulai;
            $acara->tanggal_selesai = $request->tanggal_selesai;
            $acara->warna_label = $request->warna_label;
            $acara->save();

            Log::info('Acara berhasil diupdate (Guru API)', ['acara_id' => $acara->id, 'user_id' => $userId]);

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Acara berhasil diperbarui.',
                    'data' => $acara->load('user'),
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error saat update acara (Guru API)', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     * API endpoint: DELETE /api/guru/kalender-acara/{id}
     */
    public function destroy(Request $request, $id)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');

            if (!$userId) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'User tidak ditemukan.',
                    ],
                    401,
                );
            }

            $acara = KalenderAcara::findOrFail($id);

            // Cek apakah acara milik user yang login
            if ($acara->user_id != $userId) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Anda tidak memiliki akses untuk menghapus acara ini.',
                    ],
                    403,
                );
            }

            $acara->delete(); // Soft Delete

            Log::info('Acara berhasil dihapus (Guru API)', ['acara_id' => $acara->id, 'user_id' => $userId]);

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Acara berhasil dihapus.',
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error saat hapus acara (Guru API)', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Get events for calendar (used by Flutter calendar).
     * API endpoint: GET /api/guru/kalender-acara/events
     */
    public function getEvents(Request $request)
    {
        try {
            $start = $request->get('start');
            $end = $request->get('end');
            $search = $request->get('search');
            $filterStart = $request->get('filter_start');
            $filterEnd = $request->get('filter_end');

            Log::info('Request getEvents API (Guru)', [
                'start' => $start,
                'end' => $end,
                'search' => $search,
                'filter_start' => $filterStart,
                'filter_end' => $filterEnd,
            ]);

            if (!$start || !$end) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Parameter start dan end wajib diisi.',
                    ],
                    400,
                );
            }

            $startYear = Carbon::parse($start)->year;
            $endYear = Carbon::parse($end)->year;

            // Ambil data libur nasional
            $liburEvents = [];
            for ($year = $startYear; $year <= $endYear; $year++) {
                $holidaysForYear = $this->getHolidaysForYear($year);
                foreach ($holidaysForYear as $date => $name) {
                    $liburEvents[] = [
                        'title' => $name,
                        'start' => $date,
                        'end' => $date,
                        'display' => 'background',
                        'backgroundColor' => '#ff6b6b',
                        'borderColor' => '#ff6b6b',
                        'className' => 'fc-holiday',
                    ];
                }
            }

            // Ambil acara dari database
            $query = KalenderAcara::query();

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul_acara', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%");
                });
            }

            if ($filterStart && $filterEnd) {
                $query->whereBetween('tanggal_mulai', [$filterStart, $filterEnd]);
            }

            $acaraList = $query->get();

            Log::info('Acara ditemukan API (Guru)', ['count' => $acaraList->count()]);

            $acaraEvents = [];
            foreach ($acaraList as $event) {
                $acaraEvents[] = [
                    'id' => $event->id,
                    'title' => $event->judul_acara,
                    'start' => $event->tanggal_mulai->toISOString(),
                    'end' => $event->tanggal_selesai->toISOString(),
                    'backgroundColor' => $event->warna_label,
                    'borderColor' => $event->warna_label,
                    'textColor' => '#FFFFFF',
                ];
            }

            $allEvents = array_merge($acaraEvents, $liburEvents);

            Log::info('Total events API (Guru)', ['count' => count($allEvents)]);

            return response()->json($allEvents, 200);
        } catch (\Exception $e) {
            Log::error('Error di getEvents API (Guru)', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal memuat event kalender: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    private function getHolidaysForYear($year)
    {
        $dataResmi2025 = [
            '2025-01-01' => 'Tahun Baru 2025 Masehi',
            '2025-01-27' => 'Isra Mikraj Nabi Muhammad SAW',
            '2025-01-29' => 'Tahun Baru Imlek 2576 Kongzili',
            '2025-03-29' => 'Hari Suci Nyepi (Tahun Baru Saka 1947)',
            '2025-03-31' => 'Idul Fitri 1446 H',
            '2025-04-01' => 'Idul Fitri 1446 H',
            '2025-04-18' => 'Wafat Yesus Kristus',
            '2025-04-20' => 'Kebangkitan Yesus Kristus (Paskah)',
            '2025-05-01' => 'Hari Buruh Internasional',
            '2025-05-12' => 'Hari Raya Waisak 2569 BE',
            '2025-05-29' => 'Kenaikan Yesus Kristus',
            '2025-06-01' => 'Hari Lahir Pancasila',
            '2025-06-06' => 'Idul Adha 1446 H',
            '2025-06-27' => 'Tahun Baru Islam 1447 H',
            '2025-08-17' => 'Proklamasi Kemerdekaan RI',
            '2025-09-05' => 'Maulid Nabi Muhammad SAW',
            '2025-12-25' => 'Kelahiran Yesus Kristus',
            '2025-01-28' => 'Cuti Bersama Tahun Baru Imlek',
            '2025-03-28' => 'Cuti Bersama Hari Suci Nyepi',
            '2025-04-02' => 'Cuti Bersama Idul Fitri',
            '2025-04-03' => 'Cuti Bersama Idul Fitri',
            '2025-04-04' => 'Cuti Bersama Idul Fitri',
            '2025-04-07' => 'Cuti Bersama Idul Fitri',
            '2025-05-13' => 'Cuti Bersama Hari Raya Waisak',
            '2025-05-30' => 'Cuti Bersama Kenaikan Yesus Kristus',
            '2025-06-09' => 'Cuti Bersama Idul Adha',
            '2025-12-26' => 'Cuti Bersama Kelahiran Yesus Kristus',
        ];

        if ($year === 2025) {
            return $dataResmi2025;
        }

        try {
            $apiUrl = "https://api-harilibur.vercel.app/api?year={$year}";
            $apiResponse = @file_get_contents($apiUrl);
            if ($apiResponse !== false) {
                $apiData = json_decode($apiResponse, true);
                if (is_array($apiData) && !empty($apiData)) {
                    $holidays = [];
                    foreach ($apiData as $holiday) {
                        if (isset($holiday['holiday_date']) && isset($holiday['holiday_name'])) {
                            $holidays[$holiday['holiday_date']] = $holiday['holiday_name'];
                        }
                    }
                    return $holidays;
                }
            }
        } catch (\Exception $e) {
            Log::warning('API libur gagal (Guru API)', ['year' => $year, 'error' => $e->getMessage()]);
        }

        return [];
    }
}
