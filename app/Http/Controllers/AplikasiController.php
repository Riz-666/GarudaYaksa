<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AplikasiController extends Controller
{
    private $appPath = 'aplikasi';

    /**
     * Check if aplikasi exists
     */
    public function checkAplikasi()
    {
        try {
            // Pastikan folder exists
            if (!Storage::disk('local')->exists($this->appPath)) {
                Storage::disk('local')->makeDirectory($this->appPath);
            }

            $files = Storage::disk('local')->files($this->appPath);
            $apkFile = collect($files)->first(function($file) {
                return str_ends_with(strtolower($file), '.apk');
            });

            return response()->json([
                'exists' => !is_null($apkFile),
                'filename' => $apkFile ? basename($apkFile) : null,
                'size' => $apkFile ? Storage::disk('local')->size($apkFile) : 0,
                'last_modified' => $apkFile ? Storage::disk('local')->lastModified($apkFile) : null
            ]);
        } catch (\Exception $e) {
            Log::error('Error checking aplikasi: ' . $e->getMessage());
            return response()->json([
                'exists' => false,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Upload aplikasi (Kepsek only)
     */
    public function upload(Request $request)
    {
        try {
            // Validasi
            $request->validate([
                'aplikasi' => 'required|file|max:204800' // max 200MB
            ], [
                'aplikasi.required' => 'File aplikasi harus diupload',
                'aplikasi.max' => 'Ukuran file maksimal 200MB'
            ]);

            $file = $request->file('aplikasi');

            // Cek extension manual karena mimes:apk mungkin ga support
            $extension = strtolower($file->getClientOriginalExtension());
            if ($extension !== 'apk') {
                return response()->json([
                    'success' => false,
                    'message' => 'File harus berformat .apk'
                ], 422);
            }

            // Pastikan folder exists
            if (!Storage::disk('local')->exists($this->appPath)) {
                Storage::disk('local')->makeDirectory($this->appPath);
            }

            // Hapus aplikasi lama jika ada
            $oldFiles = Storage::disk('local')->files($this->appPath);
            foreach ($oldFiles as $oldFile) {
                if (str_ends_with(strtolower($oldFile), '.apk')) {
                    Storage::disk('local')->delete($oldFile);
                    Log::info('Deleted old APK: ' . $oldFile);
                }
            }

            // Upload aplikasi baru
            $filename = 'app-' . now()->format('YmdHis') . '.apk';
            $path = $file->storeAs($this->appPath, $filename, 'local');

            Log::info('New APK uploaded: ' . $path);

            return response()->json([
                'success' => true,
                'message' => 'Aplikasi berhasil diupload',
                'filename' => $filename,
                'size' => Storage::disk('local')->size($path),
                'path' => $path
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Upload APK failed: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload aplikasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download aplikasi (All authenticated users)
     */
    public function download()
    {
        try {
            // Pastikan folder exists
            if (!Storage::disk('local')->exists($this->appPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Folder aplikasi tidak ditemukan'
                ], 404);
            }

            $files = Storage::disk('local')->files($this->appPath);
            $apkFile = collect($files)->first(function($file) {
                return str_ends_with(strtolower($file), '.apk');
            });

            if (!$apkFile) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aplikasi belum tersedia'
                ], 404);
            }

            $fullPath = Storage::disk('local')->path($apkFile);

            if (!file_exists($fullPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File aplikasi tidak ditemukan'
                ], 404);
            }

            Log::info('APK downloaded by user: ' . auth()->user()->email);

            return response()->download($fullPath, 'SekolahApp.apk', [
                'Content-Type' => 'application/vnd.android.package-archive',
            ]);

        } catch (\Exception $e) {
            Log::error('Download APK failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal mendownload aplikasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete aplikasi (Kepsek only)
     */
    public function delete()
    {
        try {
            if (!Storage::disk('local')->exists($this->appPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Folder aplikasi tidak ditemukan'
                ], 404);
            }

            $files = Storage::disk('local')->files($this->appPath);
            $deleted = false;

            foreach ($files as $file) {
                if (str_ends_with(strtolower($file), '.apk')) {
                    Storage::disk('local')->delete($file);
                    Log::info('APK deleted: ' . $file);
                    $deleted = true;
                }
            }

            if ($deleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aplikasi berhasil dihapus'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Aplikasi tidak ditemukan'
                ], 404);
            }

        } catch (\Exception $e) {
            Log::error('Delete APK failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus aplikasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get aplikasi info
     */
    public function info()
    {
        try {
            // Pastikan folder exists
            if (!Storage::disk('local')->exists($this->appPath)) {
                Storage::disk('local')->makeDirectory($this->appPath);
            }

            $files = Storage::disk('local')->files($this->appPath);
            $apkFile = collect($files)->first(function($file) {
                return str_ends_with(strtolower($file), '.apk');
            });

            if (!$apkFile) {
                return response()->json([
                    'exists' => false,
                    'message' => 'Aplikasi belum tersedia'
                ]);
            }

            $size = Storage::disk('local')->size($apkFile);
            $lastModified = Storage::disk('local')->lastModified($apkFile);

            return response()->json([
                'exists' => true,
                'filename' => basename($apkFile),
                'size' => $size,
                'size_formatted' => $this->formatBytes($size),
                'last_modified' => date('d M Y H:i', $lastModified),
                'last_modified_timestamp' => $lastModified
            ]);

        } catch (\Exception $e) {
            Log::error('Get APK info failed: ' . $e->getMessage());

            return response()->json([
                'exists' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper: Format bytes to human readable
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
