<?php

namespace App\Http\Controllers\Kepsek;

use \Notification;
use App\Http\Controllers\Controller;
use App\Models\KalenderAcara;
use App\Models\User;
use App\Notifications\KalenderAcaraCreatedNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Services\FcmService;
use Illuminate\Support\Facades\Log;

class KalenderAcaraController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $filterStart = $request->get('start_date');
        $filterEnd = $request->get('end_date');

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

        // Paginate untuk setiap kategori (9 items per page)
        $acaraList = $query->orderBy('tanggal_mulai', 'asc')->paginate(9, ['*'], 'all');
        $acaraAkanDatang = (clone $query)->upcoming()->paginate(9, ['*'], 'upcoming');
        $acaraTerbaru = (clone $query)->orderBy('created_at', 'desc')->paginate(9, ['*'], 'terbaru');
        $acaraTerdahulu = (clone $query)->past()->paginate(9, ['*'], 'past');

        return view('kepsek.kalender-acara.index', compact('acaraList', 'acaraAkanDatang', 'acaraTerbaru', 'acaraTerdahulu'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'judul_acara' => 'required|string|max:150',
                'deskripsi' => 'nullable|string',
                'lokasi' => 'required|string',
                'tanggal_mulai' => 'required|date|before_or_equal:tanggal_selesai',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
                'warna_label' => 'required|string|max:7',
            ]);

            $acara = new KalenderAcara();
            $acara->judul_acara = $request->judul_acara;
            $acara->deskripsi = $request->deskripsi;
            $acara->lokasi = $request->lokasi;
            $acara->tanggal_mulai = $request->tanggal_mulai;
            $acara->tanggal_selesai = $request->tanggal_selesai;
            $acara->warna_label = $request->warna_label;
            $acara->save();

            // Kirim notifikasi ke orang tua (pastikan $acara sudah ada)
            try {
                $ortus = User::where('role', 'ortu')->get();
                if ($ortus->isNotEmpty()) {
                    Notification::send($ortus, new KalenderAcaraCreatedNotification($acara));
                    Log::info('Notifikasi berhasil dikirim', ['jumlah_ortu' => $ortus->count()]);
                }
            } catch (\Exception $e) {
                // Jika notifikasi gagal, jangan sampai bikin acara gagal dibuat
                Log::error('Notifikasi gagal dikirim', ['error' => $e->getMessage()]);
            }

            // 🔥 TAMBAHIN INI - KIRIM FCM KE GURU DAN ORTU
            try {
                $fcmService = new FcmService();

                // Kirim ke GURU
                $gurus = User::where('role', 'guru')
                    ->whereNotNull('fcm_token')
                    ->pluck('fcm_token')
                    ->toArray();

                if (!empty($gurus)) {
                    $fcmService->sendToMultipleUsers(
                        $gurus,
                        'Acara Baru Ditambahkan 📅',
                        "Acara baru dari Kepsek: {$acara->judul_acara}",
                        [
                            'type' => 'kalender_acara_created',
                            'acara_id' => (string) $acara->id,
                            'source' => 'web_kepsek',
                        ]
                    );
                }

                // Kirim ke ORTU
                $ortus = User::where('role', 'ortu')
                    ->whereNotNull('fcm_token')
                    ->pluck('fcm_token')
                    ->toArray();

                if (!empty($ortus)) {
                    $fcmService->sendToMultipleUsers(
                        $ortus,
                        'Acara Baru 📅',
                        "Ada acara baru: {$acara->judul_acara}",
                        [
                            'type' => 'kalender_acara_created',
                            'acara_id' => (string) $acara->id,
                            'source' => 'web_kepsek',
                        ]
                    );
                }
            } catch (\Exception $e) {
                Log::error('FCM notification gagal (create acara): ' . $e->getMessage());
            }

            Log::info('Acara berhasil dibuat', ['acara_id' => $acara->id]);

            return response()->json(['message' => 'Acara berhasil ditambahkan.'], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validasi gagal saat membuat acara', ['errors' => $e->errors()]);
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Error saat membuat acara', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function show(KalenderAcara $kalender_acara)
    {
        return view('kepsek.kalender-acara.show', compact('kalender_acara'));
    }

    public function edit(KalenderAcara $kalender_acara)
    {
        return view('kepsek.kalender-acara.edit', compact('kalender_acara'));
    }

    public function update(Request $request, KalenderAcara $kalender_acara)
    {
        try {
            $request->validate([
                'judul_acara' => 'required|string|max:150',
                'deskripsi' => 'nullable|string',
                'lokasi' => 'required|string',
                'tanggal_mulai' => 'required|date|before_or_equal:tanggal_selesai',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
                'warna_label' => 'required|string|max:7',
            ]);

            $kalender_acara->judul_acara = $request->judul_acara;
            $kalender_acara->deskripsi = $request->deskripsi;
            $kalender_acara->lokasi = $request->lokasi;
            $kalender_acara->tanggal_mulai = $request->tanggal_mulai;
            $kalender_acara->tanggal_selesai = $request->tanggal_selesai;
            $kalender_acara->warna_label = $request->warna_label;
            $kalender_acara->save();

            Log::info('Acara berhasil diupdate', ['acara_id' => $kalender_acara->id]);

            // 🔥 TAMBAHIN INI - KIRIM FCM KE GURU DAN ORTU
            try {
                $fcmService = new FcmService();

                // Kirim ke GURU
                $gurus = User::where('role', 'guru')
                    ->whereNotNull('fcm_token')
                    ->pluck('fcm_token')
                    ->toArray();

                if (!empty($gurus)) {
                    $fcmService->sendToMultipleUsers(
                        $gurus,
                        'Acara Diupdate 📅',
                        "Acara '{$kalender_acara->judul_acara}' telah diperbarui",
                        [
                            'type' => 'kalender_acara_updated',
                            'acara_id' => (string) $kalender_acara->id,
                            'source' => 'web_kepsek',
                        ]
                    );
                }

                // Kirim ke ORTU
                $ortus = User::where('role', 'ortu')
                    ->whereNotNull('fcm_token')
                    ->pluck('fcm_token')
                    ->toArray();

                if (!empty($ortus)) {
                    $fcmService->sendToMultipleUsers(
                        $ortus,
                        'Acara Diperbarui 📅',
                        "Acara '{$kalender_acara->judul_acara}' telah diperbarui",
                        [
                            'type' => 'kalender_acara_updated',
                            'acara_id' => (string) $kalender_acara->id,
                            'source' => 'web_kepsek',
                        ]
                    );
                }
            } catch (\Exception $e) {
                Log::error('FCM notification gagal (update acara): ' . $e->getMessage());
            }

            return response()->json(['message' => 'Acara berhasil diperbarui.'], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validasi gagal saat update acara', ['errors' => $e->errors()]);
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Error saat update acara', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(KalenderAcara $kalender_acara)
    {
        try {
            $kalender_acara->delete();

            Log::info('Acara berhasil dihapus', ['acara_id' => $kalender_acara->id]);

            return response()->json(['message' => 'Acara berhasil dihapus.'], 200);
        } catch (\Exception $e) {
            Log::error('Error saat hapus acara', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function getEvents(Request $request)
    {
        try {
            $start = $request->get('start');
            $end = $request->get('end');
            $search = $request->get('search');
            $filterStart = $request->get('filter_start');
            $filterEnd = $request->get('filter_end');

            Log::info('Request getEvents', [
                'start' => $start,
                'end' => $end,
                'search' => $search,
                'filter_start' => $filterStart,
                'filter_end' => $filterEnd
            ]);

            $startYear = \Carbon\Carbon::parse($start)->year;
            $endYear = \Carbon\Carbon::parse($end)->year;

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

            Log::info('Acara ditemukan', ['count' => $acaraList->count()]);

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

            Log::info('Total events', ['count' => count($allEvents)]);

            return response()->json($allEvents);
        } catch (\Exception $e) {
            Log::error('Error di getEvents', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Gagal memuat acara: ' . $e->getMessage()], 500);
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
            Log::warning('API libur gagal', ['year' => $year, 'error' => $e->getMessage()]);
        }

        return [];
    }
}
