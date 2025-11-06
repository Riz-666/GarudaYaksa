<?php

namespace App\Http\Controllers\Api\Kepsek;

use App\Http\Controllers\Controller;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\Pendaftaran;
use App\Models\GuruStaff;
use App\Models\SiteSetting;
use Barryvdh\DomPDF\Facade\Pdf;

class PendaftaranController extends Controller
{
    /**
     * Display a listing of pendaftaran - PURE QUERY BUILDER
     */
    public function index(Request $request)
    {
        try {
            // Query builder - PURE SQL
            $query = DB::table('pendaftaran')
                ->select(['id', 'no_pendaftaran', 'nama_siswa', 'nik_siswa', 'program', 'status', 'tahun_ajaran', 'created_at', 'updated_at'])
                ->whereNull('deleted_at'); // Untuk soft deletes

            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nama_siswa', 'like', "%{$search}%")
                        ->orWhere('no_pendaftaran', 'like', "%{$search}%")
                        ->orWhere('nik_siswa', 'like', "%{$search}%");
                });
            }

            // Filter by status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Filter by program
            if ($request->filled('program')) {
                $query->where('program', $request->program);
            }

            // Sorting
            $sortBy = $request->input('sort_by', 'created_at');
            $sortOrder = $request->input('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Pagination manual
            $perPage = $request->input('per_page', 15);
            $page = $request->input('page', 1);

            $total = $query->count();
            $lastPage = ceil($total / $perPage);

            $items = $query
                ->offset(($page - 1) * $perPage)
                ->limit($perPage)
                ->get();

            // Statistics - PURE QUERY
            $statistics = [
                'total' => DB::table('pendaftaran')->whereNull('deleted_at')->count(),
                'diajukan' => DB::table('pendaftaran')->whereNull('deleted_at')->where('status', 'diajukan')->count(),
                'diproses' => DB::table('pendaftaran')->whereNull('deleted_at')->where('status', 'diproses')->count(),
                'diterima' => DB::table('pendaftaran')->whereNull('deleted_at')->where('status', 'diterima')->count(),
                'by_program' => [
                    'kb_a' => DB::table('pendaftaran')->whereNull('deleted_at')->where('program', 'kb_a')->count(),
                    'kb_b' => DB::table('pendaftaran')->whereNull('deleted_at')->where('program', 'kb_b')->count(),
                    'tk_a' => DB::table('pendaftaran')->whereNull('deleted_at')->where('program', 'tk_a')->count(),
                    'tk_b' => DB::table('pendaftaran')->whereNull('deleted_at')->where('program', 'tk_b')->count(),
                ],
            ];

            // Manual mapping
            $result = [];
            foreach ($items as $item) {
                $result[] = [
                    'id' => $item->id,
                    'no_pendaftaran' => $item->no_pendaftaran,
                    'nama_siswa' => $item->nama_siswa,
                    'nik_siswa' => $item->nik_siswa,
                    'program' => $item->program,
                    'program_name' => $this->getProgramName($item->program),
                    'status' => $item->status,
                    'status_badge' => $this->getStatusBadge($item->status),
                    'tahun_ajaran' => $item->tahun_ajaran,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                ];
            }

            return response()->json(
                [
                    'success' => true,
                    'data' => [
                        'pendaftaran' => $result,
                        'pagination' => [
                            'current_page' => (int) $page,
                            'last_page' => (int) $lastPage,
                            'per_page' => (int) $perPage,
                            'total' => (int) $total,
                            'from' => ($page - 1) * $perPage + 1,
                            'to' => min($page * $perPage, $total),
                        ],
                        'statistics' => $statistics,
                    ],
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error in API PendaftaranController@index: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat memuat data pendaftaran.',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Display the specified pendaftaran detail - PURE QUERY BUILDER
     */
    public function show($id)
    {
        try {
            $pendaftaran = DB::table('pendaftaran')->where('id', $id)->whereNull('deleted_at')->first();

            if (!$pendaftaran) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Data tidak ditemukan',
                    ],
                    404,
                );
            }

            // Load relasi manual dengan Query Builder
            $user = DB::table('users')->where('id', $pendaftaran->user_id)->first();
            $dokumen = DB::table('dokumen_pendaftaran')->where('pendaftaran_id', $id)->first();

            // Format data untuk response
            $data = [
                'id' => $pendaftaran->id,
                'no_pendaftaran' => $pendaftaran->no_pendaftaran,
                'tahun_ajaran' => $pendaftaran->tahun_ajaran,
                'status' => $pendaftaran->status,
                'status_badge' => $this->getStatusBadge($pendaftaran->status),

                // Data Siswa
                'siswa' => [
                    'nama' => $pendaftaran->nama_siswa,
                    'nik' => $pendaftaran->nik_siswa,
                    'ttl' => $pendaftaran->ttl_siswa,
                    'usia' => $pendaftaran->usia_anak,
                    'jenis_kelamin' => $pendaftaran->jenis_kelamin,
                    'tinggi_badan' => $pendaftaran->tinggi_badan,
                    'berat_badan' => $pendaftaran->berat_badan,
                    'golongan_darah' => $pendaftaran->golongan_darah,
                    'anak_ke' => $pendaftaran->anak_ke,
                    'alamat' => $pendaftaran->alamat,
                ],

                // Data Program
                'program' => $pendaftaran->program,
                'program_name' => $this->getProgramName($pendaftaran->program),
                'jenis_pendaftaran' => $pendaftaran->jenis_pendaftaran,

                // Data Ayah
                'ayah' => [
                    'nama' => $pendaftaran->nama_ayah,
                    'ttl' => $pendaftaran->ttl_ayah,
                    'pendidikan' => $pendaftaran->pendidikan_ayah,
                    'pekerjaan' => $pendaftaran->pekerjaan_ayah,
                    'penghasilan' => $pendaftaran->penghasilan_ayah,
                ],

                // Data Ibu
                'ibu' => [
                    'nama' => $pendaftaran->nama_ibu,
                    'ttl' => $pendaftaran->ttl_ibu,
                    'pendidikan' => $pendaftaran->pendidikan_ibu,
                    'pekerjaan' => $pendaftaran->pekerjaan_ibu,
                    'penghasilan' => $pendaftaran->penghasilan_ibu,
                ],

                // Kontak
                'kontak' => [
                    'hp_ortu' => $pendaftaran->hp_ortu,
                    'no_hp_darurat' => $pendaftaran->no_hp_darurat,
                ],

                // Catatan
                'catatan_khusus' => $pendaftaran->catatan_khusus,

                // Dokumen
                'dokumen' => $this->formatDokumen($dokumen, $pendaftaran->id),

                // User (Orang Tua)
                'orang_tua' => $user
                    ? [
                        'id' => $user->id,
                        'nama' => $user->nama,
                        'email' => $user->email,
                        'no_hp' => $user->no_hp,
                    ]
                    : null,

                // Timestamps
                'created_at' => $pendaftaran->created_at,
                'updated_at' => $pendaftaran->updated_at,
            ];

            return response()->json(
                [
                    'success' => true,
                    'data' => $data,
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error in API PendaftaranController@show: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ],
                404,
            );
        }
    }

    /**
     * Update status pendaftaran - PURE QUERY BUILDER
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'status' => 'required|in:diajukan,diproses,diterima',
                'catatan' => 'nullable|string',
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

            DB::beginTransaction();

            $pendaftaran = DB::table('pendaftaran')->where('id', $id)->whereNull('deleted_at')->first();

            if (!$pendaftaran) {
                DB::rollBack();
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Data tidak ditemukan',
                    ],
                    404,
                );
            }

            $oldStatus = $pendaftaran->status;

            $updateData = [
                'status' => $request->status,
                'updated_at' => now(),
            ];

            if ($request->filled('catatan')) {
                $updateData['catatan_khusus'] = $request->catatan;
            }

            DB::table('pendaftaran')->where('id', $id)->update($updateData);

            DB::commit();

            $statusText = [
                'diajukan' => 'Diajukan',
                'diproses' => 'Sedang Diproses',
                'diterima' => 'Diterima',
            ];

            // ✅ Tambahan: Kirim notifikasi FCM ke orang tua
            try {
                $user = \App\Models\User::find($pendaftaran->user_id);

                if ($user && $user->fcm_token) {
                    $fcmService = new FcmService();
                    $fcmService->sendToUser($user->fcm_token, 'Status Pendaftaran Diupdate', "Pendaftaran {$pendaftaran->nama_siswa} - {$statusText[$request->status]}", [
                        'type' => 'pendaftaran',
                        'pendaftaran_id' => (string) $id,
                        'status' => $request->status,
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('Notifikasi FCM gagal: ' . $e->getMessage());
            }

            return response()->json(
                [
                    'success' => true,
                    'message' => "Status pendaftaran {$pendaftaran->nama_siswa} berhasil diubah menjadi {$statusText[$request->status]}",
                    'data' => [
                        'id' => $id,
                        'status' => $request->status,
                        'status_badge' => $this->getStatusBadge($request->status),
                        'catatan_khusus' => $request->catatan,
                    ],
                ],
                200,
            );
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in API PendaftaranController@updateStatus: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat mengupdate status pendaftaran.',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Get current status - PURE QUERY BUILDER
     */
    public function getStatus($id)
    {
        try {
            $pendaftaran = DB::table('pendaftaran')->where('id', $id)->whereNull('deleted_at')->first();

            if (!$pendaftaran) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Data tidak ditemukan',
                    ],
                    404,
                );
            }

            return response()->json(
                [
                    'success' => true,
                    'data' => [
                        'status' => $pendaftaran->status,
                        'status_badge' => $this->getStatusBadge($pendaftaran->status),
                        'catatan_khusus' => $pendaftaran->catatan_khusus,
                    ],
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error in API PendaftaranController@getStatus: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ],
                404,
            );
        }
    }

    /**
     * Soft delete pendaftaran - PURE QUERY BUILDER
     */
    public function destroy($id)
    {
        try {
            $pendaftaran = DB::table('pendaftaran')->where('id', $id)->whereNull('deleted_at')->first();

            if (!$pendaftaran) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Data tidak ditemukan',
                    ],
                    404,
                );
            }

            $namaSiswa = $pendaftaran->nama_siswa;

            DB::table('pendaftaran')
                ->where('id', $id)
                ->update(['deleted_at' => now()]);

            return response()->json(
                [
                    'success' => true,
                    'message' => "Pendaftaran {$namaSiswa} berhasil dihapus dan dipindahkan ke tempat sampah.",
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error in API PendaftaranController@destroy: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat menghapus pendaftaran.',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Get dokumen file (return base64 untuk mobile)
     */
    public function getDokumen($id, $jenis)
    {
        try {
            $kolomMap = [
                'akta' => 'akta_kelahiran',
                'kk' => 'kartu_keluarga',
                'pas_foto' => 'pas_foto',
                'ktp' => 'foto_ktp',
                'kms' => 'kms',
            ];

            if (!isset($kolomMap[$jenis])) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Jenis dokumen tidak valid',
                    ],
                    400,
                );
            }

            $dokumen = DB::table('dokumen_pendaftaran')->where('pendaftaran_id', $id)->first();

            if (!$dokumen) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Dokumen tidak ditemukan',
                    ],
                    404,
                );
            }

            $field = $kolomMap[$jenis];
            $filePath = $dokumen->$field;

            if (!$filePath || !Storage::disk('local')->exists($filePath)) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'File dokumen tidak ditemukan',
                    ],
                    404,
                );
            }

            $fullPath = storage_path("app/private/{$filePath}");
            $mimeType = mime_content_type($fullPath);
            $fileData = base64_encode(file_get_contents($fullPath));
            $fileSize = filesize($fullPath);

            return response()->json(
                [
                    'success' => true,
                    'data' => [
                        'jenis' => $jenis,
                        'filename' => basename($filePath),
                        'mime_type' => $mimeType,
                        'size' => $fileSize,
                        'base64' => $fileData,
                    ],
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error in API PendaftaranController@getDokumen: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal mengambil dokumen',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Get all dokumen list (tanpa base64, hanya info)
     */
    public function getDokumenList($id)
    {
        try {
            $dokumen = DB::table('dokumen_pendaftaran')->where('pendaftaran_id', $id)->first();

            if (!$dokumen) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Dokumen tidak ditemukan',
                    ],
                    404,
                );
            }

            $dokumenTypes = [
                'akta' => ['field' => 'akta_kelahiran', 'label' => 'Akta Kelahiran'],
                'kk' => ['field' => 'kartu_keluarga', 'label' => 'Kartu Keluarga'],
                'pas_foto' => ['field' => 'pas_foto', 'label' => 'Pas Foto Siswa'],
                'ktp' => ['field' => 'foto_ktp', 'label' => 'KTP Orang Tua'],
                'kms' => ['field' => 'kms', 'label' => 'KMS'],
            ];

            $result = [];
            foreach ($dokumenTypes as $key => $info) {
                $field = $info['field'];
                $filePath = $dokumen->$field;

                if ($filePath && Storage::disk('local')->exists($filePath)) {
                    $fullPath = storage_path("app/private/{$filePath}");
                    $result[] = [
                        'jenis' => $key,
                        'label' => $info['label'],
                        'filename' => basename($filePath),
                        'mime_type' => mime_content_type($fullPath),
                        'size' => filesize($fullPath),
                        'has_file' => true,
                    ];
                } else {
                    $result[] = [
                        'jenis' => $key,
                        'label' => $info['label'],
                        'has_file' => false,
                    ];
                }
            }

            return response()->json(
                [
                    'success' => true,
                    'data' => $result,
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error in API PendaftaranController@getDokumenList: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal mengambil daftar dokumen',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Get statistics - PURE QUERY BUILDER
     */
    public function getStatistics()
    {
        try {
            $recentPendaftaran = DB::table('pendaftaran')
                ->select(['id', 'no_pendaftaran', 'nama_siswa', 'program', 'status', 'created_at'])
                ->whereNull('deleted_at')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $recentFormatted = [];
            foreach ($recentPendaftaran as $item) {
                $recentFormatted[] = [
                    'id' => $item->id,
                    'no_pendaftaran' => $item->no_pendaftaran,
                    'nama_siswa' => $item->nama_siswa,
                    'program' => $this->getProgramName($item->program),
                    'status' => $item->status,
                    'created_at' => $item->created_at,
                ];
            }

            $stats = [
                'total' => DB::table('pendaftaran')->whereNull('deleted_at')->count(),
                'diajukan' => DB::table('pendaftaran')->whereNull('deleted_at')->where('status', 'diajukan')->count(),
                'diproses' => DB::table('pendaftaran')->whereNull('deleted_at')->where('status', 'diproses')->count(),
                'diterima' => DB::table('pendaftaran')->whereNull('deleted_at')->where('status', 'diterima')->count(),
                'by_program' => [
                    'kb_a' => DB::table('pendaftaran')->whereNull('deleted_at')->where('program', 'kb_a')->count(),
                    'kb_b' => DB::table('pendaftaran')->whereNull('deleted_at')->where('program', 'kb_b')->count(),
                    'tk_a' => DB::table('pendaftaran')->whereNull('deleted_at')->where('program', 'tk_a')->count(),
                    'tk_b' => DB::table('pendaftaran')->whereNull('deleted_at')->where('program', 'tk_b')->count(),
                ],
                'recent' => $recentFormatted,
            ];

            return response()->json(
                [
                    'success' => true,
                    'data' => $stats,
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error in API PendaftaranController@getStatistics: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat mengambil statistik.',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    // ========== HELPER METHODS ==========

    private function formatDokumen($dokumen, $pendaftaranId)
    {
        if (!$dokumen) {
            return null;
        }

        $dokumenTypes = [
            'akta' => ['field' => 'akta_kelahiran', 'label' => 'Akta Kelahiran'],
            'kk' => ['field' => 'kartu_keluarga', 'label' => 'Kartu Keluarga'],
            'pas_foto' => ['field' => 'pas_foto', 'label' => 'Pas Foto Siswa'],
            'ktp' => ['field' => 'foto_ktp', 'label' => 'KTP Orang Tua'],
            'kms' => ['field' => 'kms', 'label' => 'KMS'],
        ];

        $result = [];
        foreach ($dokumenTypes as $key => $info) {
            $field = $info['field'];
            $filePath = $dokumen->$field ?? null;

            $result[$key] = [
                'label' => $info['label'],
                'has_file' => !empty($filePath),
                'filename' => $filePath ? basename($filePath) : null,
                'url' => $filePath ? "/api/kepsek/pendaftaran/{$pendaftaranId}/dokumen/{$key}" : null,
            ];
        }

        return $result;
    }

    private function getStatusBadge($status)
    {
        $badges = [
            'diajukan' => 'Diajukan',
            'diproses' => 'Sedang Diproses',
            'diterima' => 'Diterima',
        ];

        return $badges[$status] ?? $status;
    }

    private function getProgramName($program)
    {
        $programs = [
            'kb_a' => 'KB A (Usia 2-3 Tahun)',
            'kb_b' => 'KB B (Usia 3-4 Tahun)',
            'tk_a' => 'TK A (Usia 4-5 Tahun)',
            'tk_b' => 'TK B (Usia 5-6 Tahun)',
        ];
        return $programs[$program] ?? '-';
    }

public function downloadPDF($id)
{
    return $this->generatePdf($id, 'download');
}

public function viewDokumenData($id)
{
    return $this->generatePdf($id, 'stream');
}

private function generatePdf($id, $mode = 'stream')
{
    try {
        // ✅ GUNAKAN ELOQUENT SEPENUHNYA (sama seperti controller web)
        $pendaftaran = Pendaftaran::with(['user', 'dokumen'])->whereNull('deleted_at')->findOrFail($id);

        if ($pendaftaran->status !== 'diterima') {
            return response()->json(['success' => false, 'message' => 'Hanya pendaftaran yang diterima yang bisa diakses'], 403);
        }

        // Ambil kepala sekolah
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

        // Ambil site setting
        $siteSetting = SiteSetting::first() ?? (object) [
            'nama_sekolah' => 'Nama Sekolah',
            'alamat' => 'Alamat Sekolah',
            'telp' => '021-12345678',
            'email' => 'info@sekolah.com',
            'kota' => 'Kota',
            'logo' => 'logo.png'
        ];

        // Format program name (sama seperti di web)
        $programNameMap = [
            'kb_a' => 'KB A (Usia 2-3 Tahun)',
            'kb_b' => 'KB B (Usia 3-4 Tahun)',
            'tk_a' => 'TK A (Usia 4-5 Tahun)',
            'tk_b' => 'TK B (Usia 5-6 Tahun)',
        ];
        $pendaftaran->program_name = $programNameMap[$pendaftaran->program] ?? '-';

        // Prepare dokumen images
        $dokumenImages = [];
        if ($pendaftaran->dokumen) {
            $dokumenTypes = [
                'akta_kelahiran' => 'Akta Kelahiran',
                'kartu_keluarga' => 'Kartu Keluarga',
                'foto_siswa' => 'Pas Foto Siswa', // sesuaikan field name
                'foto_ktp' => 'KTP Orang Tua',
                'kms' => 'KMS'
            ];

            foreach ($dokumenTypes as $field => $label) {
                $filePath = $pendaftaran->dokumen->$field ?? null;
                if ($filePath) {
                    $fullPath = storage_path("app/private/{$filePath}");
                    if (file_exists($fullPath)) {
                        $imageData = $this->convertToBase64Image($fullPath);
                        if ($imageData) {
                            $dokumenImages[] = ['label' => $label, 'image' => $imageData];
                        }
                    }
                }
            }
        }

        // Generate PDF
        $pdf = Pdf::loadView('kepsek.pendaftaran.pdf', compact(
            'pendaftaran', 'dokumenImages', 'kepalaSekolah', 'siteSetting'
        ));

        $pdf->setPaper('a4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'sans-serif',
            'chroot' => realpath(base_path()),
        ]);

        $filename = 'Data_Siswa_' . str_replace(' ', '_', $pendaftaran->nama_siswa) . '_' . $pendaftaran->no_pendaftaran . '.pdf';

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
        Log::error('API PDF Error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Gagal membuat PDF'], 500);
    }
}

    /**
     * Convert file to base64 image (ONLY IMAGES, NO PDF)
     * Menggunakan GD Library yang sudah built-in di PHP/Hosting
     */
    private function convertToBase64Image($filePath)
    {
        try {
            if (!file_exists($filePath)) {
                Log::warning('File not found: ' . $filePath);
                return null;
            }

            $mimeType = mime_content_type($filePath);

            // SKIP PDF FILES (karena butuh Imagick untuk convert)
            if ($mimeType === 'application/pdf') {
                Log::info('PDF file skipped (hosting limitation): ' . basename($filePath));
                return null;
            }

            // Process ONLY image files menggunakan GD
            if (strpos($mimeType, 'image/') === 0) {

                // Check if GD is available
                if (!extension_loaded('gd')) {
                    Log::error('GD extension not available');
                    return null;
                }

                $imageData = file_get_contents($filePath);
                $image = @imagecreatefromstring($imageData);

                if ($image === false) {
                    Log::warning('Failed to create image from: ' . basename($filePath));
                    return null;
                }

                $width = imagesx($image);
                $height = imagesy($image);

                // Resize jika terlalu besar (untuk optimasi PDF size)
                $maxWidth = 1200;
                if ($width > $maxWidth) {
                    $newWidth = $maxWidth;
                    $newHeight = (int)(($height / $width) * $newWidth);

                    $resized = imagecreatetruecolor($newWidth, $newHeight);

                    // Preserve transparency untuk PNG/GIF
                    if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
                        imagealphablending($resized, false);
                        imagesavealpha($resized, true);
                        $transparent = imagecolorallocatealpha($resized, 255, 255, 255, 127);
                        imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
                    }

                    imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

                    // Convert ke base64
                    ob_start();
                    switch ($mimeType) {
                        case 'image/jpeg':
                        case 'image/jpg':
                            imagejpeg($resized, null, 85);
                            break;
                        case 'image/png':
                            imagepng($resized, null, 8);
                            break;
                        case 'image/gif':
                            imagegif($resized, null);
                            break;
                        case 'image/webp':
                            imagewebp($resized, null, 85);
                            break;
                        default:
                            imagejpeg($resized, null, 85);
                    }
                    $imageData = ob_get_clean();

                    imagedestroy($image);
                    imagedestroy($resized);
                } else {
                    // Jika ukuran sudah OK, langsung encode
                    // Tapi tetap optimize
                    ob_start();
                    switch ($mimeType) {
                        case 'image/jpeg':
                        case 'image/jpg':
                            imagejpeg($image, null, 85);
                            break;
                        case 'image/png':
                            imagepng($image, null, 8);
                            break;
                        case 'image/gif':
                            imagegif($image, null);
                            break;
                        case 'image/webp':
                            imagewebp($image, null, 85);
                            break;
                        default:
                            imagejpeg($image, null, 85);
                    }
                    $imageData = ob_get_clean();

                    imagedestroy($image);
                }

                return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
            }

            return null;

        } catch (\Exception $e) {
            Log::error('Error converting image: ' . $e->getMessage(), [
                'file' => basename($filePath)
            ]);
            return null;
        }
    }
}
