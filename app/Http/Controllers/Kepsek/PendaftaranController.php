<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\GuruStaff;
use App\Models\Pendaftaran;
use App\Models\SiteSetting;
use App\Notifications\PendaftaranUpdatedNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\FcmService;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    /**
     * Display a listing of pendaftaran
     */
    public function index(Request $request)
    {
        try {
            // Query builder
            $query = Pendaftaran::with('user');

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

            // Get paginated results
            $pendaftaran = $query->orderBy('created_at', 'desc')
                                 ->paginate(10)
                                 ->withQueryString();

            // Statistics
            $totalDiajukan = Pendaftaran::where('status', 'diajukan')->count();
            $totalDiproses = Pendaftaran::where('status', 'diproses')->count();
            $totalDiterima = Pendaftaran::where('status', 'diterima')->count();
            $totalPendaftaran = Pendaftaran::count();

            return view('kepsek.pendaftaran.pendaftaran', compact(
                'pendaftaran',
                'totalDiajukan',
                'totalDiproses',
                'totalDiterima',
                'totalPendaftaran'
            ));

        } catch (\Exception $e) {
            Log::error('Error in PendaftaranController@index: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data pendaftaran.');
        }
    }

    /**
     * Display the specified pendaftaran detail (AJAX)
     */
    public function show($id)
    {
        try {
            $pendaftaran = Pendaftaran::with(['user', 'dokumen'])->findOrFail($id);

            // Return HTML partial for modal
            return view('kepsek.pendaftaran.detail', compact('pendaftaran'));

        } catch (\Exception $e) {
            Log::error('Error in PendaftaranController@show: ' . $e->getMessage());
            return response()->json([
                'error' => 'Data tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Get current status (AJAX)
     */
    public function getStatus($id)
    {
        try {
            $pendaftaran = Pendaftaran::findOrFail($id);

            return response()->json([
                'status' => $pendaftaran->status,
            ]);

        } catch (\Exception $e) {
            Log::error('Error in PendaftaranController@getStatus: ' . $e->getMessage());
            return response()->json([
                'error' => 'Data tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Update status pendaftaran
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:diajukan,diproses,diterima',
                'catatan' => 'nullable|string'
            ]);

            DB::beginTransaction();

            $pendaftaran = Pendaftaran::findOrFail($id);

            $oldStatus = $pendaftaran->status;
            $pendaftaran->status = $request->status;

            if ($request->filled('catatan')) {
                $pendaftaran->catatan_khusus = $request->catatan;
            }

            $pendaftaran->save();

            DB::commit();

            // Status text for message
            $statusText = [
                'diajukan' => 'Diajukan',
                'diproses' => 'Sedang Diproses',
                'diterima' => 'Diterima'
            ];

            // Kirim notifikasi ke ORTU yang punya pendaftaran ini
            $ortu = $pendaftaran->user;
            $ortu->notify(new PendaftaranUpdatedNotification($pendaftaran, $oldStatus, $request->status));

            // 🔥 TAMBAHIN INI - KIRIM FCM KE ORTU
            try {
                $fcmService = new FcmService();
                if ($ortu->fcm_token) {
                    $statusText = [
                        'diajukan' => 'Diajukan',
                        'diproses' => 'Sedang Diproses',
                        'diterima' => 'Diterima'
                    ];

                    $emoji = [
                        'diajukan' => '📝',
                        'diproses' => '⏳',
                        'diterima' => '✅'
                    ];

                    $fcmService->sendToUser(
                        $ortu->fcm_token,
                        "Status Pendaftaran {$emoji[$request->status]}",
                        "Pendaftaran {$pendaftaran->nama_siswa} telah {$statusText[$request->status]}",
                        [
                            'type' => 'pendaftaran_status_updated',
                            'pendaftaran_id' => (string) $pendaftaran->id,
                            'old_status' => $oldStatus,
                            'new_status' => $request->status,
                            'source' => 'web_kepsek',
                        ]
                    );
                }
            } catch (\Exception $e) {
                Log::error('FCM notification gagal (pendaftaran status update): ' . $e->getMessage());
            }

            return response()->json([
                'message' => "Status pendaftaran {$pendaftaran->nama_siswa} berhasil diubah menjadi {$statusText[$request->status]}",
                'status' => $request->status,
                'pendaftaran' => $pendaftaran
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in PendaftaranController@updateStatus: ' . $e->getMessage());
            return response()->json([
                'message' => 'Terjadi kesalahan saat mengupdate status pendaftaran.'
            ], 500);
        }
    }

    /**
     * Soft delete pendaftaran
     */
    public function destroy($id)
    {
        try {
            $pendaftaran = Pendaftaran::findOrFail($id);
            $namaSiswa = $pendaftaran->nama_siswa;

            // Soft delete
            $pendaftaran->delete();

            return response()->json([
                'message' => "Pendaftaran {$namaSiswa} berhasil dihapus dan dipindahkan ke tempat sampah."
            ]);

        } catch (\Exception $e) {
            Log::error('Error in PendaftaranController@destroy: ' . $e->getMessage());
            return response()->json([
                'message' => 'Terjadi kesalahan saat menghapus pendaftaran.'
            ], 500);
        }
    }

    /**
     * Export pendaftaran data (optional - untuk future feature)
     */
    public function export(Request $request)
    {
        // TODO: Implement export to Excel/PDF
        try {
            return response()->json([
                'message' => 'Export feature coming soon!'
            ], 501);

        } catch (\Exception $e) {
            Log::error('Error in PendaftaranController@export: ' . $e->getMessage());
            return response()->json([
                'message' => 'Terjadi kesalahan saat export data.'
            ], 500);
        }
    }

    /**
     * Bulk update status (optional - untuk future feature)
     */
    public function bulkUpdateStatus(Request $request)
    {
        try {
            $request->validate([
                'ids' => 'required|array',
                'ids.*' => 'exists:pendaftaran,id',
                'status' => 'required|in:diajukan,diproses,diterima'
            ]);

            DB::beginTransaction();

            $updated = Pendaftaran::whereIn('id', $request->ids)
                                 ->update(['status' => $request->status]);

            DB::commit();

            $statusText = [
                'diajukan' => 'Diajukan',
                'diproses' => 'Sedang Diproses',
                'diterima' => 'Diterima'
            ];

            return response()->json([
                'message' => "Berhasil mengubah status {$updated} pendaftaran menjadi {$statusText[$request->status]}"
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in PendaftaranController@bulkUpdateStatus: ' . $e->getMessage());
            return response()->json([
                'message' => 'Terjadi kesalahan saat mengupdate status.'
            ], 500);
        }
    }

    /**
     * Get statistics dashboard (optional - untuk dashboard)
     */
    public function getStatistics()
    {
        try {
            $stats = [
                'total' => Pendaftaran::count(),
                'diajukan' => Pendaftaran::where('status', 'diajukan')->count(),
                'diproses' => Pendaftaran::where('status', 'diproses')->count(),
                'diterima' => Pendaftaran::where('status', 'diterima')->count(),
                'by_program' => [
                    'kb_a' => Pendaftaran::where('program', 'kb_a')->count(),
                    'kb_b' => Pendaftaran::where('program', 'kb_b')->count(),
                    'tk_a' => Pendaftaran::where('program', 'tk_a')->count(),
                    'tk_b' => Pendaftaran::where('program', 'tk_b')->count(),
                ],
                'recent' => Pendaftaran::latest()->take(5)->get()
            ];

            return response()->json($stats);

        } catch (\Exception $e) {
            Log::error('Error in PendaftaranController@getStatistics: ' . $e->getMessage());
            return response()->json([
                'message' => 'Terjadi kesalahan saat mengambil statistik.'
            ], 500);
        }
    }

    public function tampilkanDokumen($id, $jenis)
    {
        // Mapping jenis ke kolom di tabel dokumen
        $kolomMap = [
            'akta' => 'akta_kelahiran',
            'kk' => 'kartu_keluarga',
            'pas_foto' => 'foto_siswa',
            'ktp' => 'foto_ktp',
            'kms' => 'kms',
        ];

        if (!isset($kolomMap[$jenis])) {
            abort(400, 'Jenis dokumen tidak valid');
        }

        // Ambil dokumen berdasarkan pendaftaran_id
        $dokumen = \App\Models\DokumenPendaftaran::where('pendaftaran_id', $id)->firstOrFail();

        $filePath = $dokumen->{$kolomMap[$jenis]};

        if (!$filePath || !Storage::disk('local')->exists($filePath)) {
            abort(404, 'File dokumen tidak ditemukan');
        }

        $fullPath = storage_path("app/private/{$filePath}");
        $mimeType = mime_content_type($fullPath);
        $filename = basename($filePath);

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => "inline; filename=\"{$filename}\"",
        ]);
    }

    public function downloadPDF($id)
    {
        try {
            $pendaftaran = Pendaftaran::with(['user', 'dokumen'])->findOrFail($id);

            // Cek apakah status diterima
            if ($pendaftaran->status !== 'diterima') {
                return redirect()->back()->with('error', 'Hanya pendaftaran yang sudah diterima yang dapat diunduh.');
            }

            // --- AMBIL DATA KEPALA SEKOLAH DARI GuruStaff ---
            // Query ini mencari berbagai variasi nama jabatan Kepala Sekolah
            $kepalaSekolah = GuruStaff::where(function($query) {
                    $query->where('jabatan', 'Kepala Sekolah')
                        ->orWhere('jabatan', 'LIKE', '%Kepala Sekolah%')
                        ->orWhere('jabatan', 'LIKE', '%kepala sekolah%')
                        ->orWhere('jabatan', 'LIKE', '%KEPALA SEKOLAH%');
                })
                ->first();

            // Jika tidak ada kepala sekolah, gunakan data default atau null
            if (!$kepalaSekolah) {
                // Opsi 1: Gunakan data dummy
                $kepalaSekolah = (object) [
                    'nama' => 'Nama Kepala Sekolah, S.Pd',
                    'nip' => '123456789012345678',
                    'jabatan' => 'Kepala Sekolah' // Bisa juga diisi default
                ];
            }

            // Prepare dokumen images (TANPA PDF conversion, hanya images)
            $dokumenImages = [];

            if ($pendaftaran->dokumen) {
                $dokumenTypes = [
                    'akta_kelahiran' => 'Akta Kelahiran',
                    'kartu_keluarga' => 'Kartu Keluarga',
                    'foto_siswa' => 'Pas Foto Siswa',
                    'foto_ktp' => 'KTP Orang Tua',
                    'kms' => 'KMS'
                ];

                foreach ($dokumenTypes as $field => $label) {
                    if ($pendaftaran->dokumen->$field) {
                        $filePath = $pendaftaran->dokumen->$field;
                        $fullPath = storage_path("app/private/{$filePath}");

                        if (file_exists($fullPath)) {
                            $imageData = $this->convertToBase64Image($fullPath);
                            if ($imageData) {
                                $dokumenImages[] = [
                                    'label' => $label,
                                    'image' => $imageData
                                ];
                            }
                        }
                    }
                }
            }

            // Load view PDF
            $pdf = Pdf::loadView('kepsek.pendaftaran.pdf', compact('pendaftaran', 'dokumenImages', 'kepalaSekolah'));

            // Set paper size dan orientasi
            $pdf->setPaper('a4', 'portrait');

            // Set options untuk DomPDF
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'sans-serif',
                'enable_php' => false,
                'chroot' => realpath(base_path()),
            ]);

            // Generate filename
            $filename = 'Data_Siswa_' . str_replace(' ', '_', $pendaftaran->nama_siswa) . '_' . $pendaftaran->no_pendaftaran . '.pdf';

            // Download PDF
            return $pdf->download($filename);

        } catch (\Exception $e) {
            Log::error('Error in downloadPDF: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Gagal mengunduh data siswa: ' . $e->getMessage());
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
public function viewDokumenData($id)
    {
        try {
            $pendaftaran = Pendaftaran::with(['user', 'dokumen'])->findOrFail($id);

            // Cek apakah status diterima
            if ($pendaftaran->status !== 'diterima') {
                return redirect()->back()->with('error', 'Hanya pendaftaran yang sudah diterima yang dapat dilihat.');
            }

            // --- AMBIL DATA KEPALA SEKOLAH DARI GuruStaff ---
            // Query ini mencari berbagai variasi nama jabatan Kepala Sekolah
            $kepalaSekolah = GuruStaff::where(function($query) {
                    $query->where('jabatan', 'Kepala Sekolah')
                        ->orWhere('jabatan', 'LIKE', '%Kepala Sekolah%')
                        ->orWhere('jabatan', 'LIKE', '%kepala sekolah%')
                        ->orWhere('jabatan', 'LIKE', '%KEPALA SEKOLAH%');
                })
                ->first();

            // Jika tidak ada kepala sekolah, gunakan data default atau null
            if (!$kepalaSekolah) {
                // Opsi 1: Gunakan data dummy
                $kepalaSekolah = (object) [
                    'nama' => 'Nama Kepala Sekolah, S.Pd',
                    'nip' => '123456789012345678',
                    'jabatan' => 'Kepala Sekolah' // Bisa juga diisi default
                ];
            }

            // Prepare dokumen images (SAMA SEPERTI downloadPDF)
            $dokumenImages = [];

            if ($pendaftaran->dokumen) {
                $dokumenTypes = [
                    'akta_kelahiran' => 'Akta Kelahiran',
                    'kartu_keluarga' => 'Kartu Keluarga',
                    'foto_siswa' => 'Pas Foto Siswa',
                    'foto_ktp' => 'KTP Orang Tua',
                    'kms' => 'KMS'
                ];

                foreach ($dokumenTypes as $field => $label) {
                    if ($pendaftaran->dokumen->$field) {
                        $filePath = $pendaftaran->dokumen->$field;
                        $fullPath = storage_path("app/private/{$filePath}");

                        if (file_exists($fullPath)) {
                            $imageData = $this->convertToBase64Image($fullPath); // Asumsikan fungsi ini ada di controller
                            if ($imageData) {
                                $dokumenImages[] = [
                                    'label' => $label,
                                    'image' => $imageData
                                ];
                            }
                        }
                    }
                }
            }

            // Ambil site setting
            $siteSetting = SiteSetting::first(); // Pastikan model SiteSetting ada dan bisa diakses

            // Load view PDF (bukan generate PDF, tapi view HTML)
            // Tambahkan $kepalaSekolah ke dalam compact
            $pdf = Pdf::loadView('kepsek.pendaftaran.pdf', compact('pendaftaran', 'dokumenImages', 'kepalaSekolah', 'siteSetting'));

            // Set paper size dan orientasi
            $pdf->setPaper('a4', 'portrait');

            // Set options untuk DomPDF
            $pdf->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'sans-serif',
                'enable_php' => false,
                'chroot' => realpath(base_path()),
            ]);

            // Stream ke browser (bukan download)
            return $pdf->stream('Data_Siswa_' . str_replace(' ', '_', $pendaftaran->nama_siswa) . '.pdf');

        } catch (\Exception $e) {
            Log::error('Error in viewDokumenData: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Gagal menampilkan data siswa: ' . $e->getMessage());
        }
    }

}
