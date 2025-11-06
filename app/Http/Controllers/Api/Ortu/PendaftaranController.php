<?php

namespace App\Http\Controllers\Api\Ortu;

use App\Http\Controllers\Controller;
use App\Models\DokumenPendaftaran;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Notifications\NewRegistrationNotification;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\GuruStaff;
use App\Models\SiteSetting;

class PendaftaranController extends Controller
{
    /**
     * List semua pendaftaran milik orang tua yang login
     */
    public function index(Request $request)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');

            $query = Pendaftaran::where('user_id', $userId)->with('dokumen');

            // Search
            if ($request->filled('search')) {
                $searchTerm = $request->input('search');
                $query->where('nama_siswa', 'like', "%{$searchTerm}%");
            }

            // Filter by status
            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }

            // Sorting
            $pendaftaran = $query->orderBy('updated_at', 'desc')->get();

            // Transform data
            $data = $pendaftaran->map(function ($item) {
                return [
                    'id' => $item->id,
                    'no_pendaftaran' => $item->no_pendaftaran,
                    'nama_siswa' => $item->nama_siswa,
                    'nik_siswa' => $item->nik_siswa,
                    'program' => $item->program,
                    'program_name' => $item->program_name,
                    'status' => $item->status,
                    'status_badge' => $this->getStatusBadge($item->status),
                    'tahun_ajaran' => $item->tahun_ajaran,
                    'created_at' => $item->created_at->toIso8601String(),
                    'updated_at' => $item->updated_at->toIso8601String(),
                ];
            });

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Data pendaftaran berhasil diambil',
                    'data' => $data,
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Ortu Pendaftaran Index Error: ' . $e->getMessage());

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat mengambil data pendaftaran',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Detail pendaftaran
     */
    public function show(Request $request, $id)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');

            $pendaftaran = Pendaftaran::where('id', $id)->where('user_id', $userId)->with('dokumen')->first();

            if (!$pendaftaran) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Data pendaftaran tidak ditemukan',
                    ],
                    404,
                );
            }

            // Format data lengkap
            $data = [
                'id' => $pendaftaran->id,
                'no_pendaftaran' => $pendaftaran->no_pendaftaran,
                'tahun_ajaran' => $pendaftaran->tahun_ajaran,

                // Program
                'program' => $pendaftaran->program,
                'program_name' => $pendaftaran->program_name,
                'jenis_pendaftaran' => $pendaftaran->jenis_pendaftaran,

                // Data Siswa
                'nama_siswa' => $pendaftaran->nama_siswa,
                'nik_siswa' => $pendaftaran->nik_siswa,
                'ttl_siswa' => $pendaftaran->ttl_siswa,
                'usia_anak' => $pendaftaran->usia_anak,
                'jenis_kelamin' => $pendaftaran->jenis_kelamin,
                'anak_ke' => $pendaftaran->anak_ke,
                'tinggi_badan' => $pendaftaran->tinggi_badan,
                'berat_badan' => $pendaftaran->berat_badan,
                'golongan_darah' => $pendaftaran->golongan_darah,
                'alamat' => $pendaftaran->alamat,
                'catatan_khusus' => $pendaftaran->catatan_khusus,

                // Data Orang Tua
                'nama_ayah' => $pendaftaran->nama_ayah,
                'ttl_ayah' => $pendaftaran->ttl_ayah,
                'pendidikan_ayah' => $pendaftaran->pendidikan_ayah,
                'pekerjaan_ayah' => $pendaftaran->pekerjaan_ayah,
                'penghasilan_ayah' => $pendaftaran->penghasilan_ayah,

                'nama_ibu' => $pendaftaran->nama_ibu,
                'ttl_ibu' => $pendaftaran->ttl_ibu,
                'pendidikan_ibu' => $pendaftaran->pendidikan_ibu,
                'pekerjaan_ibu' => $pendaftaran->pekerjaan_ibu,
                'penghasilan_ibu' => $pendaftaran->penghasilan_ibu,

                'hp_ortu' => $pendaftaran->hp_ortu,
                'no_hp_darurat' => $pendaftaran->no_hp_darurat,

                // Status
                'status' => $pendaftaran->status,
                'status_badge' => $this->getStatusBadge($pendaftaran->status),

                // Dokumen
                'dokumen' => [
                    'pas_foto' => $pendaftaran->dokumen?->pas_foto ? true : false,
                    'foto_ktp' => $pendaftaran->dokumen?->foto_ktp ? true : false,
                    'kartu_keluarga' => $pendaftaran->dokumen?->kartu_keluarga ? true : false,
                    'akta_kelahiran' => $pendaftaran->dokumen?->akta_kelahiran ? true : false,
                    'kms' => $pendaftaran->dokumen?->kms ? true : false,
                ],

                'created_at' => $pendaftaran->created_at->toIso8601String(),
                'updated_at' => $pendaftaran->updated_at->toIso8601String(),
            ];

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Detail pendaftaran berhasil diambil',
                    'data' => $data,
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Ortu Pendaftaran Show Error: ' . $e->getMessage());

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat mengambil detail pendaftaran',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Store pendaftaran baru
     */

    public function store(Request $request)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');

            // Validasi
            $validator = Validator::make(
                $request->all(),
                [
                    // Program
                    'program' => 'required|in:kb_a,kb_b,tk_a,tk_b',
                    'jenis_pendaftaran' => 'required|in:baru,pindahan,naik_kelas',

                    // Data Siswa
                    'nama_siswa' => 'required|string|max:100',
                    'nik_siswa' => 'required|string|max:20|unique:pendaftaran,nik_siswa',
                    'tempat_lahir' => 'required|string|max:50',
                    'tanggal_lahir' => 'required|date',
                    'usia_anak' => 'required|integer|min:2|max:7',
                    'jenis_kelamin' => 'required|in:L,P',
                    'anak_ke' => 'nullable|integer|min:1',
                    'tinggi_badan' => 'nullable|integer',
                    'berat_badan' => 'nullable|integer',
                    'golongan_darah' => 'nullable|in:A,B,AB,O',
                    'alamat' => 'required|string',
                    'catatan_khusus' => 'nullable|string',

                    // Data Orang Tua
                    'nama_ayah' => 'required|string|max:100',
                    'ttl_ayah' => 'required|date',
                    'pendidikan_ayah' => 'required|string|max:100',
                    'pekerjaan_ayah' => 'required|string|max:100',
                    'penghasilan_ayah' => 'nullable|numeric',

                    'nama_ibu' => 'required|string|max:100',
                    'ttl_ibu' => 'required|date',
                    'pendidikan_ibu' => 'required|string|max:100',
                    'pekerjaan_ibu' => 'required|string|max:100',
                    'penghasilan_ibu' => 'nullable|numeric',

                    'hp_ortu' => 'required|string|max:20',
                    'no_hp_darurat' => 'nullable|string|max:20',

                    // Dokumen
                    'pas_foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
                    'foto_ktp' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
                    'kartu_keluarga' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
                    'akta_kelahiran' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
                    'kms' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
                ],
                [
                    'nik_siswa.unique' => 'NIK sudah terdaftar dalam sistem.',
                    'pas_foto.required' => 'Pas foto wajib diupload.',
                    'foto_ktp.required' => 'Foto KTP wajib diupload.',
                    'kartu_keluarga.required' => 'Kartu Keluarga wajib diupload.',
                    'akta_kelahiran.required' => 'Akta Kelahiran wajib diupload.',
                    '*.max' => 'Ukuran file maksimal 2MB.',
                ],
            );

            if ($validator->fails()) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Validasi gagal',
                        'errors' => $validator->errors(),
                    ],
                    422,
                );
            }

            DB::beginTransaction();

            // Gabungkan Tempat, Tanggal Lahir
            $ttl = $request->tempat_lahir . ', ' . \Carbon\Carbon::parse($request->tanggal_lahir)->format('d F Y');

            // Simpan Data Pendaftaran
            $pendaftaran = Pendaftaran::create([
                'tahun_ajaran' => date('Y'),
                'user_id' => $userId,
                'program' => $request->program,
                'jenis_pendaftaran' => $request->jenis_pendaftaran,
                'nama_siswa' => $request->nama_siswa,
                'nik_siswa' => $request->nik_siswa,
                'ttl_siswa' => $ttl,
                'usia_anak' => $request->usia_anak,
                'jenis_kelamin' => $request->jenis_kelamin,
                'anak_ke' => $request->anak_ke,
                'tinggi_badan' => $request->tinggi_badan,
                'berat_badan' => $request->berat_badan,
                'golongan_darah' => $request->golongan_darah,
                'alamat' => $request->alamat,
                'catatan_khusus' => $request->catatan_khusus,
                'nama_ayah' => $request->nama_ayah,
                'ttl_ayah' => $request->ttl_ayah,
                'pendidikan_ayah' => $request->pendidikan_ayah,
                'pekerjaan_ayah' => $request->pekerjaan_ayah,
                'penghasilan_ayah' => $request->penghasilan_ayah,
                'nama_ibu' => $request->nama_ibu,
                'ttl_ibu' => $request->ttl_ibu,
                'pendidikan_ibu' => $request->pendidikan_ibu,
                'pekerjaan_ibu' => $request->pekerjaan_ibu,
                'penghasilan_ibu' => $request->penghasilan_ibu,
                'hp_ortu' => $request->hp_ortu,
                'no_hp_darurat' => $request->no_hp_darurat,
                'status' => 'diajukan',
            ]);

            // Base path untuk private storage
            $basePath = "private/pendaftaran/{$pendaftaran->id}";

            // Upload dan Simpan Dokumen ke Private Storage
            $dokumenData = ['pendaftaran_id' => $pendaftaran->id];

            if ($request->hasFile('pas_foto')) {
                $dokumenData['pas_foto'] = $request->file('pas_foto')->store("{$basePath}/pas_foto", 'local');
            }

            if ($request->hasFile('foto_ktp')) {
                $dokumenData['foto_ktp'] = $request->file('foto_ktp')->store("{$basePath}/ktp", 'local');
            }

            if ($request->hasFile('kartu_keluarga')) {
                $dokumenData['kartu_keluarga'] = $request->file('kartu_keluarga')->store("{$basePath}/kk", 'local');
            }

            if ($request->hasFile('akta_kelahiran')) {
                $dokumenData['akta_kelahiran'] = $request->file('akta_kelahiran')->store("{$basePath}/akta", 'local');
            }

            if ($request->hasFile('kms')) {
                $dokumenData['kms'] = $request->file('kms')->store("{$basePath}/kms", 'local');
            }

            DokumenPendaftaran::create($dokumenData);

            // Kirim notifikasi ke semua Kepsek via FCM
            try {
                $fcmService = new FcmService();
                $kepseks = \App\Models\User::where('role', 'kepsek')->whereNotNull('fcm_token')->pluck('fcm_token')->toArray();

                if (!empty($kepseks)) {
                    $fcmService->sendToMultipleUsers($kepseks, 'Pendaftaran Baru', "Pendaftaran baru dari {$pendaftaran->nama_siswa}", [
                        'type' => 'pendaftaran',
                        'pendaftaran_id' => (string) $pendaftaran->id,
                        'action' => 'new',
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('Notifikasi FCM gagal: ' . $e->getMessage());
            }

            DB::commit();

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Pendaftaran berhasil dibuat',
                    'data' => [
                        'id' => $pendaftaran->id,
                        'no_pendaftaran' => $pendaftaran->no_pendaftaran,
                        'nama_siswa' => $pendaftaran->nama_siswa,
                        'status' => $pendaftaran->status,
                    ],
                ],
                201,
            );
        } catch (\Exception $e) {
            DB::rollBack();

            if (isset($pendaftaran->id)) {
                Storage::disk('local')->deleteDirectory("private/pendaftaran/{$pendaftaran->id}");
            }

            Log::error('Ortu Pendaftaran Store Error: ' . $e->getMessage());
            Log::error('Stack Trace: ' . $e->getTraceAsString());

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menyimpan pendaftaran',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Update pendaftaran (hanya jika status masih 'diajukan')
     */
    public function update(Request $request, $id)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');

            // Ambil pendaftaran milik user yang login
            $pendaftaran = Pendaftaran::where('id', $id)->where('user_id', $userId)->with('dokumen')->first();

            if (!$pendaftaran) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Data pendaftaran tidak ditemukan',
                    ],
                    404,
                );
            }

            // Cek apakah masih bisa diedit
            if ($pendaftaran->status !== 'diajukan') {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Pendaftaran yang sudah diproses tidak dapat diedit',
                    ],
                    403,
                );
            }

            // Validasi
            $validator = Validator::make(
                $request->all(),
                [
                    // Program
                    'program' => 'required|in:kb_a,kb_b,tk_a,tk_b',
                    'jenis_pendaftaran' => 'required|in:baru,pindahan,naik_kelas',

                    // Data Siswa
                    'nama_siswa' => 'required|string|max:100',
                    'nik_siswa' => 'required|string|max:20|unique:pendaftaran,nik_siswa,' . $id,
                    'tempat_lahir' => 'required|string|max:50',
                    'tanggal_lahir' => 'required|date',
                    'usia_anak' => 'required|integer|min:2|max:7',
                    'jenis_kelamin' => 'required|in:L,P',
                    'anak_ke' => 'nullable|integer|min:1',
                    'tinggi_badan' => 'nullable|integer',
                    'berat_badan' => 'nullable|integer',
                    'golongan_darah' => 'nullable|in:A,B,AB,O',
                    'alamat' => 'required|string',
                    'catatan_khusus' => 'nullable|string',

                    // Data Orang Tua
                    'nama_ayah' => 'required|string|max:100',
                    'ttl_ayah' => 'required|date',
                    'pendidikan_ayah' => 'required|string|max:100',
                    'pekerjaan_ayah' => 'required|string|max:100',
                    'penghasilan_ayah' => 'nullable|numeric',

                    'nama_ibu' => 'required|string|max:100',
                    'ttl_ibu' => 'required|date',
                    'pendidikan_ibu' => 'required|string|max:100',
                    'pekerjaan_ibu' => 'required|string|max:100',
                    'penghasilan_ibu' => 'nullable|numeric',

                    'hp_ortu' => 'required|string|max:20',
                    'no_hp_darurat' => 'nullable|string|max:20',

                    // Dokumen (nullable karena opsional saat edit)
                    'pas_foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                    'foto_ktp' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
                    'kartu_keluarga' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
                    'akta_kelahiran' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
                    'kms' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
                ],
                [
                    'nik_siswa.unique' => 'NIK sudah terdaftar dalam sistem.',
                    '*.max' => 'Ukuran file maksimal 2MB.',
                ],
            );

            if ($validator->fails()) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Validasi gagal',
                        'errors' => $validator->errors(),
                    ],
                    422,
                );
            }

            DB::beginTransaction();

            // Gabungkan Tempat, Tanggal Lahir
            $ttl = $request->tempat_lahir . ', ' . \Carbon\Carbon::parse($request->tanggal_lahir)->format('d F Y');

            // Update Data Pendaftaran
            $pendaftaran->update([
                'program' => $request->program,
                'jenis_pendaftaran' => $request->jenis_pendaftaran,
                'nama_siswa' => $request->nama_siswa,
                'nik_siswa' => $request->nik_siswa,
                'ttl_siswa' => $ttl,
                'usia_anak' => $request->usia_anak,
                'jenis_kelamin' => $request->jenis_kelamin,
                'anak_ke' => $request->anak_ke,
                'tinggi_badan' => $request->tinggi_badan,
                'berat_badan' => $request->berat_badan,
                'golongan_darah' => $request->golongan_darah,
                'alamat' => $request->alamat,
                'catatan_khusus' => $request->catatan_khusus,
                'nama_ayah' => $request->nama_ayah,
                'ttl_ayah' => $request->ttl_ayah,
                'pendidikan_ayah' => $request->pendidikan_ayah,
                'pekerjaan_ayah' => $request->pekerjaan_ayah,
                'penghasilan_ayah' => $request->penghasilan_ayah,
                'nama_ibu' => $request->nama_ibu,
                'ttl_ibu' => $request->ttl_ibu,
                'pendidikan_ibu' => $request->pendidikan_ibu,
                'pekerjaan_ibu' => $request->pekerjaan_ibu,
                'penghasilan_ibu' => $request->penghasilan_ibu,
                'hp_ortu' => $request->hp_ortu,
                'no_hp_darurat' => $request->no_hp_darurat,
            ]);

            // Base path untuk private storage
            $basePath = "private/pendaftaran/{$pendaftaran->id}";

            // Ambil atau buat dokumen record
            $dokumen = $pendaftaran->dokumen ?? new DokumenPendaftaran(['pendaftaran_id' => $pendaftaran->id]);

            // Update Dokumen (hanya jika ada file baru)
            if ($request->hasFile('pas_foto')) {
                if ($dokumen->pas_foto && Storage::disk('local')->exists($dokumen->pas_foto)) {
                    Storage::disk('local')->delete($dokumen->pas_foto);
                }
                $dokumen->pas_foto = $request->file('pas_foto')->store("{$basePath}/pas_foto", 'local');
            }

            if ($request->hasFile('foto_ktp')) {
                if ($dokumen->foto_ktp && Storage::disk('local')->exists($dokumen->foto_ktp)) {
                    Storage::disk('local')->delete($dokumen->foto_ktp);
                }
                $dokumen->foto_ktp = $request->file('foto_ktp')->store("{$basePath}/ktp", 'local');
            }

            if ($request->hasFile('kartu_keluarga')) {
                if ($dokumen->kartu_keluarga && Storage::disk('local')->exists($dokumen->kartu_keluarga)) {
                    Storage::disk('local')->delete($dokumen->kartu_keluarga);
                }
                $dokumen->kartu_keluarga = $request->file('kartu_keluarga')->store("{$basePath}/kk", 'local');
            }

            if ($request->hasFile('akta_kelahiran')) {
                if ($dokumen->akta_kelahiran && Storage::disk('local')->exists($dokumen->akta_kelahiran)) {
                    Storage::disk('local')->delete($dokumen->akta_kelahiran);
                }
                $dokumen->akta_kelahiran = $request->file('akta_kelahiran')->store("{$basePath}/akta", 'local');
            }

            if ($request->hasFile('kms')) {
                if ($dokumen->kms && Storage::disk('local')->exists($dokumen->kms)) {
                    Storage::disk('local')->delete($dokumen->kms);
                }
                $dokumen->kms = $request->file('kms')->store("{$basePath}/kms", 'local');
            }

            // Simpan dokumen
            $dokumen->save();

            DB::commit();

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Pendaftaran berhasil diperbarui',
                    'data' => [
                        'id' => $pendaftaran->id,
                        'no_pendaftaran' => $pendaftaran->no_pendaftaran,
                        'nama_siswa' => $pendaftaran->nama_siswa,
                        'status' => $pendaftaran->status,
                    ],
                ],
                200,
            );
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Ortu Pendaftaran Update Error: ' . $e->getMessage());
            Log::error('Stack Trace: ' . $e->getTraceAsString());

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat memperbarui pendaftaran',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Delete pendaftaran (hanya jika status masih 'diajukan')
     */
    public function destroy(Request $request, $id)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');

            $pendaftaran = Pendaftaran::where('id', $id)->where('user_id', $userId)->first();

            if (!$pendaftaran) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Data pendaftaran tidak ditemukan',
                    ],
                    404,
                );
            }

            // Cek apakah bisa dihapus
            if ($pendaftaran->status !== 'diajukan') {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Pendaftaran yang sudah diproses tidak dapat dihapus',
                    ],
                    403,
                );
            }

            DB::beginTransaction();

            // Hapus direktori dokumen secara keseluruhan
            $basePath = "private/pendaftaran/{$pendaftaran->id}";
            if (Storage::disk('local')->exists($basePath)) {
                Storage::disk('local')->deleteDirectory($basePath);
            }

            // Hapus record dokumen dari database (PERMANENT)
            if ($pendaftaran->dokumen) {
                $pendaftaran->dokumen->forceDelete();
            }

            // Hapus record pendaftaran (PERMANENT)
            $pendaftaran->forceDelete();

            DB::commit();

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Pendaftaran berhasil dihapus',
                ],
                200,
            );
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Ortu Pendaftaran Delete Error: ' . $e->getMessage());
            Log::error('Stack Trace: ' . $e->getTraceAsString());

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menghapus pendaftaran',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Upload dokumen untuk pendaftaran yang sudah ada
     */
    public function uploadDokumen(Request $request, $id)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');

            $pendaftaran = Pendaftaran::where('id', $id)->where('user_id', $userId)->with('dokumen')->first();

            if (!$pendaftaran) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Data pendaftaran tidak ditemukan',
                    ],
                    404,
                );
            }

            // Validasi jenis dokumen
            $validator = Validator::make($request->all(), [
                'jenis' => 'required|in:pas_foto,foto_ktp,kartu_keluarga,akta_kelahiran,kms',
                'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Validasi gagal',
                        'errors' => $validator->errors(),
                    ],
                    422,
                );
            }

            $jenis = $request->input('jenis');
            $basePath = "private/pendaftaran/{$pendaftaran->id}";

            // Ambil atau buat dokumen record
            $dokumen = $pendaftaran->dokumen ?? new DokumenPendaftaran(['pendaftaran_id' => $pendaftaran->id]);

            // Hapus file lama jika ada
            if ($dokumen->$jenis && Storage::disk('local')->exists($dokumen->$jenis)) {
                Storage::disk('local')->delete($dokumen->$jenis);
            }

            // Upload file baru
            $jenisFolder = str_replace('_', '', $jenis);
            if ($jenis == 'kartu_keluarga') {
                $jenisFolder = 'kk';
            }

            $filePath = $request->file('file')->store("{$basePath}/{$jenisFolder}", 'local');
            $dokumen->$jenis = $filePath;
            $dokumen->save();

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Dokumen berhasil diupload',
                    'data' => [
                        'jenis' => $jenis,
                        'uploaded' => true,
                    ],
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Ortu Upload Dokumen Error: ' . $e->getMessage());

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat mengupload dokumen',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Get/Download dokumen
     */
    public function getDokumen(Request $request, $id, $jenis)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');

            // Validasi jenis dokumen
            $allowedTypes = ['pas_foto', 'foto_ktp', 'kartu_keluarga', 'akta_kelahiran', 'kms'];
            if (!in_array($jenis, $allowedTypes)) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Jenis dokumen tidak valid',
                    ],
                    400,
                );
            }

            // Ambil pendaftaran milik user yang login
            $pendaftaran = Pendaftaran::where('id', $id)->where('user_id', $userId)->with('dokumen')->first();

            if (!$pendaftaran) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Data pendaftaran tidak ditemukan',
                    ],
                    404,
                );
            }

            // Cek apakah dokumen ada
            if (!$pendaftaran->dokumen || !$pendaftaran->dokumen->$jenis) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Dokumen tidak ditemukan',
                    ],
                    404,
                );
            }

            $filePath = $pendaftaran->dokumen->$jenis;

            // Cek apakah file exist di storage
            if (!Storage::disk('local')->exists($filePath)) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'File tidak ditemukan di storage',
                    ],
                    404,
                );
            }

            // Get file content
            $file = Storage::disk('local')->get($filePath);
            $mimeType = Storage::disk('local')->mimeType($filePath);
            $fileName = basename($filePath);

            // Encode file to base64 untuk dikirim ke mobile
            $base64 = base64_encode($file);

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Dokumen berhasil diambil',
                    'data' => [
                        'file_name' => $fileName,
                        'mime_type' => $mimeType,
                        'file_base64' => $base64,
                    ],
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Ortu Get Dokumen Error: ' . $e->getMessage());

            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat mengambil dokumen',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Helper: Get status badge text
     */
    private function getStatusBadge($status)
    {
        $badges = [
            'diajukan' => 'Diajukan',
            'diproses' => 'Sedang Diproses',
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
        ];

        return $badges[$status] ?? 'Unknown';
    }

    public function downloadSuratPenerimaan(Request $request, $id)
{
    return $this->generateSuratPenerimaan($request, $id, 'download');
}

public function viewSuratPenerimaan(Request $request, $id)
{
    return $this->generateSuratPenerimaan($request, $id, 'stream');
}

private function generateSuratPenerimaan(Request $request, $id, $mode = 'stream')
{
    try {
        $userId = $request->attributes->get('auth_user_id');
        $pendaftaran = Pendaftaran::where('id', $id)
            ->where('user_id', $userId)
            ->with('dokumen')
            ->first();

        if (!$pendaftaran) {
            return response()->json(['success' => false, 'message' => 'Pendaftaran tidak ditemukan'], 404);
        }

        if ($pendaftaran->status !== 'diterima') {
            return response()->json(['success' => false, 'message' => 'Hanya pendaftaran yang diterima yang bisa mengakses surat ini'], 403);
        }

        // Ambil data pendukung
        $siteSetting = SiteSetting::first() ?? (object) [
            'nama_sekolah' => 'KB - TK Garuda Yaksa',
            'alamat' => 'Alamat Sekolah',
            'telp' => '021-12345678',
            'email' => 'info@sekolah.com',
            'kota' => 'Kota',
            'logo' => 'logo.png'
        ];

        $kepalaSekolah = GuruStaff::where(function($q) {
            $q->where('jabatan', 'Kepala Sekolah')
              ->orWhere('jabatan', 'like', '%Kepala Sekolah%');
        })->first();

        if (!$kepalaSekolah) {
            $kepalaSekolah = (object) [
                'nama' => 'Nama Kepala Sekolah, S.Pd',
                'nip' => '123456789012345678',
                'jabatan' => 'Kepala Sekolah'
            ];
        }

        // Generate PDF
        $pdf = Pdf::loadView('ortu.pendaftaran.bukti_penerimaan', compact(
            'pendaftaran', 'siteSetting', 'kepalaSekolah'
        ));

        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'sans-serif',
            'chroot' => realpath(base_path()),
        ]);

        $filename = 'Surat_Penerimaan_' . str_replace(' ', '_', $pendaftaran->nama_siswa) . '_' . $pendaftaran->no_pendaftaran . '.pdf';

        if ($mode === 'download') {
            return response($pdf->output(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', "attachment; filename=\"$filename\"");
        } else {
            return response($pdf->output(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', "inline; filename=\"$filename\"");
        }

    } catch (\Exception $e) {
        \Log::error('API Surat Penerimaan Error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Gagal membuat surat penerimaan'], 500);
    }
}
}
