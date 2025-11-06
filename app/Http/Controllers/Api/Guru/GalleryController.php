<?php

namespace App\Http\Controllers\Api\Guru;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');

            $query = Galeri::where('user_id', $userId);

            // Filter
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")->orWhere('deskripsi', 'like', "%{$search}%");
                });
            }

            if ($request->filled('tipe')) {
                $query->where('tipe', $request->tipe);
            }

            if ($request->filled('kategori')) {
                $query->where('kategori', $request->kategori);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Pagination
            $galleries = $query->orderBy('created_at', 'desc')->paginate(12);

            // Statistics
            $totalFoto = Galeri::where('user_id', $userId)->where('tipe', 'foto')->count();

            $totalVideo = Galeri::where('user_id', $userId)->where('tipe', 'video')->count();

            $totalDisetujui = Galeri::where('user_id', $userId)->where('status', 'disetujui')->count();

            $totalMenunggu = Galeri::where('user_id', $userId)->where('status', 'menunggu')->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'galleries' => $galleries->items(),
                    'pagination' => [
                        'current_page' => $galleries->currentPage(),
                        'last_page' => $galleries->lastPage(),
                        'per_page' => $galleries->perPage(),
                        'total' => $galleries->total(),
                    ],
                    'statistics' => [
                        'total_foto' => $totalFoto,
                        'total_video' => $totalVideo,
                        'total_disetujui' => $totalDisetujui,
                        'total_menunggu' => $totalMenunggu,
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal memuat data gallery',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function store(Request $request)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');

            $request->validate([
                'judul' => 'required|string|max:255',
                'tipe' => 'required|in:foto,video',
                'kategori' => 'required|in:kegiatan,acara',
                'deskripsi' => 'nullable|string',
                'file' => 'required|file|mimes:jpeg,png,jpg,webp,mp4,mov,avi|max:51200',
            ]);

            $data = $request->only(['judul', 'tipe', 'kategori', 'deskripsi']);
            $data['user_id'] = $userId;
            $data['status'] = 'menunggu';

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $extension = $file->getClientOriginalExtension();
                $filename = 'gallery_' . time() . '_' . Str::slug($request->judul) . '.' . $extension;
                $path = $file->storeAs('gallery', $filename, 'public');
                $data['file_path'] = $path;
            }

            Galeri::create($data);

            // ✅ Tambahan: Kirim notifikasi FCM ke semua kepsek
            try {
                $fcmService = new FcmService();
                $kepseks = \App\Models\User::where('role', 'kepsek')->whereNotNull('fcm_token')->pluck('fcm_token')->toArray();

                if (!empty($kepseks)) {
                    $fcmService->sendToMultipleUsers($kepseks, 'Gallery Baru Diajukan', "Gallery baru: {$request->judul}", [
                        'type' => 'gallery',
                        'action' => 'new_submission',
                    ]);
                }
            } catch (\Exception $e) {
                \Log::error('Notifikasi FCM gagal: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Gallery berhasil ditambahkan dan menunggu persetujuan',
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal menambahkan gallery',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function show(Request $request, $id)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');
            $gallery = Galeri::where('id', $id)->where('user_id', $userId)->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => $gallery,
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gallery tidak ditemukan',
                ],
                404,
            );
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');
            $gallery = Galeri::where('id', $id)->where('user_id', $userId)->firstOrFail();

            $request->validate([
                'judul' => 'required|string|max:255',
                'tipe' => 'required|in:foto,video',
                'kategori' => 'required|in:kegiatan,acara',
                'deskripsi' => 'nullable|string',
                'file' => 'nullable|file|mimes:jpeg,png,jpg,webp,mp4,mov,avi|max:51200',
            ]);

            $data = $request->only(['judul', 'tipe', 'kategori', 'deskripsi']);

            // Jika status revisi/ditolak, dan user edit, status kembali ke menunggu
            if (in_array($gallery->status, ['revisi', 'ditolak'])) {
                $data['status'] = 'menunggu';
            }

            if ($request->hasFile('file')) {
                // Hapus file lama
                if ($gallery->file_path && Storage::disk('public')->exists($gallery->file_path)) {
                    Storage::disk('public')->delete($gallery->file_path);
                }

                $file = $request->file('file');
                $extension = $file->getClientOriginalExtension();
                $filename = 'gallery_' . time() . '_' . Str::slug($request->judul) . '.' . $extension;
                $path = $file->storeAs('gallery', $filename, 'public');
                $data['file_path'] = $path;
            }

            $gallery->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Gallery berhasil diperbarui' . (in_array($gallery->status, ['revisi', 'ditolak']) ? ' dan menunggu persetujuan kembali' : ''),
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal memperbarui gallery',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            $userId = $request->attributes->get('auth_user_id');
            $gallery = Galeri::where('id', $id)->where('user_id', $userId)->firstOrFail();

            // Hapus file fisik
            if ($gallery->file_path && Storage::disk('public')->exists($gallery->file_path)) {
                Storage::disk('public')->delete($gallery->file_path);
            }

            $gallery->forceDelete();

            return response()->json([
                'success' => true,
                'message' => 'Gallery berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal menghapus gallery',
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }
}
