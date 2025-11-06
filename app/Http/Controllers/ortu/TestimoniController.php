<?php
namespace App\Http\Controllers\ortu;

use Notification;
use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Testimoni;
use App\Models\User;
use App\Notifications\NewTestimoniNotification;
use App\Services\FcmService; // 🔥 TAMBAHIN INI
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; // 🔥 TAMBAHIN INI
use Illuminate\Support\Facades\Validator;

class TestimoniController extends Controller
{
    // Halaman Form Testimoni
    public function create()
    {
        // Ambil data pendaftaran user yang statusnya 'diterima' dan belum punya testimoni
        $pendaftaranList = Pendaftaran::where('user_id', Auth::id())
            ->where('status', 'diterima')
            ->whereDoesntHave('testimoni')
            ->orderBy('created_at', 'desc')
            ->get();

        // Cek jika tidak ada pendaftaran yang bisa diberi testimoni
        if ($pendaftaranList->isEmpty()) {
            return redirect()->route('ortu.dashboard')
                ->with('swal_title', 'Tidak Ada Data!')
                ->with('swal_text', 'Anda belum memiliki pendaftaran yang diterima atau sudah memberikan testimoni.')
                ->with('swal_icon', 'info');
        }

        // Statistik untuk sidebar
        $totalTestimoni = Testimoni::approved()->count();

        return view('ortu.testimoni.create', compact('pendaftaranList', 'totalTestimoni'));
    }

    // Store Testimoni
    public function store(Request $request)
    {
        // Validasi
        $validator = Validator::make($request->all(), [
            'pendaftaran_id' => [
                'required',
                'exists:pendaftaran,id',
                function ($attribute, $value, $fail) {
                    $pendaftaran = Pendaftaran::find($value);
                    if (!$pendaftaran || $pendaftaran->user_id != Auth::id()) {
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
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('swal_title', 'Validasi Gagal!')
                ->with('swal_text', 'Periksa kembali data yang Anda masukkan.')
                ->with('swal_icon', 'error');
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
                'user_id' => Auth::id(),
            ]);

            // 🔥 KIRIM NOTIFIKASI KE KEPSEK VIA FCM
            try {
                $fcmService = new FcmService();
                $kepseks = User::where('role', 'kepsek')
                    ->whereNotNull('fcm_token')
                    ->pluck('fcm_token')
                    ->toArray();

                if (!empty($kepseks)) {
                    $user = Auth::user();
                    $fcmService->sendToMultipleUsers(
                        $kepseks,
                        'Testimoni Baru 💬',
                        "Testimoni baru dari web: {$user->nama}",
                        [
                            'type' => 'new_testimoni',
                            'testimoni_id' => (string) $testimoni->id,
                            'source' => 'web',
                        ]
                    );
                }
            } catch (\Exception $e) {
                Log::error('FCM notification gagal (testimoni web): ' . $e->getMessage());
            }

            DB::commit();

            return redirect()->route('ortu.dashboard')
                ->with('swal_title', 'Testimoni Berhasil Dikirim!')
                ->with('swal_text', 'Terima kasih atas testimoni Anda. Testimoni akan ditampilkan setelah disetujui oleh admin.')
                ->with('swal_icon', 'success');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saat simpan testimoni: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('swal_title', 'Terjadi Kesalahan!')
                ->with('swal_text', 'Gagal menyimpan testimoni: ' . $e->getMessage())
                ->with('swal_icon', 'error');
        }
    }
}
