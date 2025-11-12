<?php

namespace App\Http\Controllers\Api\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Testimoni;
use App\Models\User;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class TestimoniController extends Controller
{
    /**
     * Get options for the testimoni form.
     * API endpoint: GET /api/ortu/testimoni/form-options
     */
    public function getFormOptions(Request $request)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');
            $userRole = $request->attributes->get('auth_user_role');

            // Query pendaftaran yang diterima dan belum punya testimoni
            $pendaftaranList = Pendaftaran::where('user_id', $userId)
                ->where('status', 'diterima')
                ->whereDoesntHave('testimoni')
                ->orderBy('created_at', 'desc')
                ->get();

            if ($pendaftaranList->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda belum memiliki pendaftaran yang diterima atau sudah memberikan testimoni.',
                    'data' => ['pendaftaran_list' => []],
                ], 200);
            }

            return response()->json([
                'success' => true,
                'message' => 'Opsi pendaftaran berhasil dimuat.',
                'data' => ['pendaftaran_list' => $pendaftaranList],
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error di getFormOptions (TestimoniController)', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->attributes->get('auth_user_id'),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server. Silakan coba lagi nanti.',
            ], 500);
        }
    }

    /**
     * Store a newly created testimoni.
     * API endpoint: POST /api/ortu/testimoni
     */
    public function store(Request $request)
    {
        $userId = $request->attributes->get('auth_user_id');

        // Validasi input
        $validator = Validator::make($request->all(), [
            'pendaftaran_id' => [
                'required',
                'exists:pendaftaran,id',
                function ($attribute, $value, $fail) use ($userId) {
                    $pendaftaran = Pendaftaran::find($value);
                    if (!$pendaftaran || $pendaftaran->user_id != $userId) {
                        $fail('Data pendaftaran tidak valid.');
                    }
                    if ($pendaftaran && $pendaftaran->status != 'diterima') {
                        $fail('Testimoni hanya bisa diberikan untuk pendaftaran yang sudah diterima.');
                    }
                    if ($pendaftaran && $pendaftaran->testimoni) {
                        $fail('Anda sudah memberikan testimoni untuk pendaftaran ini.');
                    }
                },
            ],
            'isi' => 'required|string|min:50|max:1000',
        ], [
            'pendaftaran_id.required' => 'Silakan pilih data siswa.',
            'pendaftaran_id.exists' => 'Data siswa tidak ditemukan.',
            'isi.required' => 'Testimoni wajib diisi.',
            'isi.min' => 'Testimoni minimal 50 karakter.',
            'isi.max' => 'Testimoni maksimal 1000 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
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
                'user_id' => $userId,
            ]);

            DB::commit();

            // Kirim notifikasi FCM ke semua kepsek
            try {
                $fcmService = new FcmService();
                $user = User::find($userId);

                $kepseks = User::where('role', 'kepsek')
                    ->whereNotNull('fcm_token')
                    ->pluck('fcm_token')
                    ->toArray();

                if (!empty($kepseks)) {
                    $fcmService->sendToMultipleUsers($kepseks, 'Testimoni Baru', "Testimoni baru dari {$user->nama}", [
                        'type' => 'testimoni',
                        'testimoni_id' => (string) $testimoni->id,
                        'action' => 'new',
                    ]);
                }
            } catch (\Exception $notifError) {
                Log::warning('Notifikasi FCM gagal dikirim', [
                    'error' => $notifError->getMessage(),
                    'user_id' => $userId,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Testimoni berhasil dikirim! Terima kasih. Testimoni akan ditampilkan setelah disetujui oleh admin.',
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error di store (TestimoniController)', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $userId,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server. Silakan coba lagi nanti.',
            ], 500);
        }
    }
}
