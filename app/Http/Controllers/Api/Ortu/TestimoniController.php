<?php

namespace App\Http\Controllers\Api\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Testimoni;
use App\Models\User;
use App\Notifications\NewTestimoniNotification;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;

class TestimoniController extends Controller
{
    /**
     * Get options for the testimoni form (e.g., list of accepted registrations).
     * API endpoint: GET /api/ortu/testimoni/form-options
     */
    public function getFormOptions(Request $request)
    {
        try {
            // ✅ Ambil user_id dari request attributes (bukan Auth facade)
            $userId = $request->attributes->get('auth_user_id');
            $userRole = $request->attributes->get('auth_user_role');

            \Log::info('TestimoniController getFormOptions - User ID: ' . $userId . ', Role: ' . $userRole);

            // Ambil data pendaftaran user yang statusnya 'diterima' dan belum punya testimoni
            $query = Pendaftaran::where('user_id', $userId)->where('status', 'diterima')->whereDoesntHave('testimoni');

            \Log::info('TestimoniController getFormOptions - Query SQL: ' . $query->toSql());
            \Log::info('TestimoniController getFormOptions - Query Bindings: ', $query->getBindings());

            $pendaftaranList = $query->orderBy('created_at', 'desc')->get();

            \Log::info('TestimoniController getFormOptions - Query Result Count: ' . $pendaftaranList->count());
            \Log::info('TestimoniController getFormOptions - Query Result Data: ', $pendaftaranList->toArray());

            // Cek jika tidak ada pendaftaran yang bisa diberi testimoni
            if ($pendaftaranList->isEmpty()) {
                \Log::info('TestimoniController getFormOptions - No valid registrations found for user: ' . $userId);
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Anda belum memiliki pendaftaran yang diterima atau sudah memberikan testimoni.',
                        'data' => [
                            'pendaftaran_list' => [],
                        ],
                    ],
                    200,
                );
            }

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Opsi pendaftaran berhasil dimuat.',
                    'data' => [
                        'pendaftaran_list' => $pendaftaranList,
                    ],
                ],
                200,
            );
        } catch (\Exception $e) {
            \Log::error('Error di getFormOptions API Testimoni (Ortu)', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal memuat opsi testimoni: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Store a newly created testimoni in storage.
     * API endpoint: POST /api/ortu/testimoni
     */
    public function store(Request $request)
    {
        // ✅ Ambil user_id dari request attributes
        $userId = $request->attributes->get('auth_user_id');

        // Validasi
        $validator = Validator::make(
            $request->all(),
            [
                'pendaftaran_id' => [
                    'required',
                    'exists:pendaftaran,id',
                    function ($attribute, $value, $fail) use ($userId) {
                        $pendaftaran = Pendaftaran::find($value);
                        if (!$pendaftaran || $pendaftaran->user_id != $userId) {
                            $fail('Data pendaftaran tidak valid.');
                        }
                        // Validasi status pendaftaran harus 'diterima'
                        if ($pendaftaran && $pendaftaran->status != 'diterima') {
                            $fail('Testimoni hanya bisa diberikan untuk pendaftaran yang sudah diterima.');
                        }
                        // Validasi belum ada testimoni untuk pendaftaran ini
                        if ($pendaftaran && $pendaftaran->testimoni) {
                            $fail('Anda sudah memberikan testimoni untuk pendaftaran ini.');
                        }
                    },
                ],
                'isi' => 'required|string|min:50|max:1000',
            ],
            [
                'pendaftaran_id.required' => 'Silakan pilih data siswa.',
                'pendaftaran_id.exists' => 'Data siswa tidak ditemukan.',
                'isi.required' => 'Testimoni wajib diisi.',
                'isi.min' => 'Testimoni minimal 50 karakter.',
                'isi.max' => 'Testimoni maksimal 1000 karakter.',
            ],
        );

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

        DB::beginTransaction();
        try {
            // Simpan testimoni
            $testimoni = Testimoni::create([
                'pendaftaran_id' => $request->pendaftaran_id,
                'isi' => $request->isi,
                'is_featured' => false,
                'disetujui_oleh' => null,
                'approved_at' => null,
                'user_id' => $userId, // ✅ Pakai $userId dari request attributes
            ]);

            DB::commit();

            // ✅ Kirim notifikasi ke semua kepsek via FCM
            try {
                $fcmService = new FcmService();
                $user = User::find($userId);

                $kepseks = \App\Models\User::where('role', 'kepsek')->whereNotNull('fcm_token')->pluck('fcm_token')->toArray();

                if (!empty($kepseks)) {
                    $fcmService->sendToMultipleUsers($kepseks, 'Testimoni Baru', "Testimoni baru dari {$user->nama}", [
                        'type' => 'testimoni',
                        'testimoni_id' => (string) $testimoni->id,
                        'action' => 'new',
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('Notifikasi FCM gagal: ' . $e->getMessage());
            }

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Testimoni berhasil dikirim! Terima kasih. Testimoni akan ditampilkan setelah disetujui oleh admin.',
                ],
                200,
            );
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error di store API Testimoni (Ortu)', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal menyimpan testimoni: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }
}
