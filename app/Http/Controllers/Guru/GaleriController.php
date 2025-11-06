<?php

namespace App\Http\Controllers\Guru;

use \Notification;
use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\User;
use App\Notifications\GallerySubmissionNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\FcmService;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    public function index(Request $request)
    {
        // Ambil query untuk galeri milik user saat ini (guru)
        $query = Galeri::where('user_id', Auth::id());

        // Filter pencarian (judul/deskripsi)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
        }

        // Filter tipe (foto/video)
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        // Filter kategori (kegiatan/acara)
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter status (menunggu/disetujui/revisi/ditolak)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Urutkan berdasarkan created_at (desc)
        $galleries = $query->orderBy('created_at', 'desc')
                          ->paginate(12);

        // Hitung statistik untuk user saat ini (guru)
        $totalFoto = Galeri::where('user_id', Auth::id())->where('tipe', 'foto')->count();
        $totalVideo = Galeri::where('user_id', Auth::id())->where('tipe', 'video')->count();
        $totalDisetujui = Galeri::where('user_id', Auth::id())->where('status', 'disetujui')->count();
        $totalMenunggu = Galeri::where('user_id', Auth::id())->where('status', 'menunggu')->count();
        $totalRevisi = Galeri::where('user_id', Auth::id())->where('status', 'revisi')->count();
        $totalDitolak = Galeri::where('user_id', Auth::id())->where('status', 'ditolak')->count();

        // ============================================
        // TRACKING NOTIFIKASI: Tandai semua galeri yang statusnya berubah sebagai sudah dilihat
        // ============================================

        // Ambil semua ID galeri milik guru ini yang statusnya disetujui/revisi/ditolak
        $viewedGalleryIds = Galeri::where('user_id', Auth::id())
            ->whereIn('status', ['disetujui', 'revisi', 'ditolak'])
            ->pluck('id')
            ->toArray();

        // Simpan ke session sebagai galeri yang sudah dilihat
        Session::put('viewed_gallery_ids_guru', $viewedGalleryIds);

        // Update timestamp terakhir kali buka halaman gallery
        Session::put('last_viewed_gallery_guru', now());

        return view('guru.gallery.gallery', compact(
            'galleries',
            'totalFoto',
            'totalVideo',
            'totalDisetujui',
            'totalMenunggu',
            'totalRevisi',
            'totalDitolak'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tipe' => 'required|in:foto,video',
            'kategori' => 'required|in:kegiatan,acara',
            'deskripsi' => 'nullable|string',
            'file' => 'required|file|mimes:jpeg,png,jpg,webp,mp4,mov,avi|max:51200', // 50MB max
        ]);

        $data = $request->only(['judul', 'tipe', 'kategori', 'deskripsi']);
        $data['user_id'] = Auth::id();
        $data['status'] = 'menunggu'; // Default status saat upload adalah menunggu

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();
            $filename = 'gallery_' . time() . '_' . Str::slug($request->judul) . '.' . $extension;
            $path = $file->storeAs('gallery', $filename, 'public');
            $data['file_path'] = $path;
        }

        $gallery = Galeri::create($data);

        // Kirim notifikasi ke SEMUA Kepsek
        $kepseks = User::where('role', 'kepsek')->get();
        Notification::send($kepseks, new GallerySubmissionNotification($gallery));

        // 🔥 TAMBAHIN INI - KIRIM FCM KE KEPSEK
        try {
            $fcmService = new \App\Services\FcmService();
            $kepseks = User::where('role', 'kepsek')
                ->whereNotNull('fcm_token')
                ->pluck('fcm_token')
                ->toArray();

            if (!empty($kepseks)) {
                $fcmService->sendToMultipleUsers(
                    $kepseks,
                    'Gallery Baru Menunggu Approval 🎨',
                    "Gallery baru dari" . Auth::user()->nama . ": {$gallery->judul}",
                    [
                        'type' => 'gallery_submission',
                        'gallery_id' => (string) $gallery->id,
                        'status' => 'menunggu',
                        'source' => 'web_guru',
                    ]
                );
            }
        } catch (\Exception $e) {
            \Log::error('FCM notification gagal (gallery submission): ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Data galeri berhasil ditambahkan dan menunggu persetujuan!'
        ]);
    }

    public function show(Galeri $gallery)
    {
        // Pastikan hanya pemilik galeri yang bisa melihat detail
        if ($gallery->user_id !== Auth::id()) {
            abort(403, 'Akses Ditolak.');
        }

        // ============================================
        // TRACKING NOTIFIKASI: Tandai galeri ini sebagai sudah dilihat jika statusnya berubah
        // ============================================
        if (in_array($gallery->status, ['disetujui', 'revisi', 'ditolak'])) {
            $viewedIds = Session::get('viewed_gallery_ids_guru', []);
            if (!in_array($gallery->id, $viewedIds)) {
                $viewedIds[] = $gallery->id;
                Session::put('viewed_gallery_ids_guru', $viewedIds);
            }
        }

        return view('guru.gallery.detail', compact('gallery'));
    }

    public function edit(Galeri $galeri)
    {
        // Pastikan hanya pemilik galeri yang bisa mengedit
        if ($galeri->user_id !== Auth::id()) {
            abort(403, 'Akses Ditolak.');
        }

        // ============================================
        // TRACKING NOTIFIKASI: Tandai galeri ini sebagai sudah dilihat saat form edit dibuka
        // ============================================
        if (in_array($galeri->status, ['disetujui', 'revisi', 'ditolak'])) {
            $viewedIds = Session::get('viewed_gallery_ids_guru', []);
            if (!in_array($galeri->id, $viewedIds)) {
                $viewedIds[] = $galeri->id;
                Session::put('viewed_gallery_ids_guru', $viewedIds);
            }
        }

        return view('guru.gallery.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        // Pastikan hanya pemilik galeri yang bisa mengupdate
        if ($galeri->user_id !== Auth::id()) {
            abort(403, 'Akses Ditolak.');
        }

        // Validasi untuk pemilik galeri (tidak termasuk status)
        $request->validate([
            'judul' => 'required|string|max:255',
            'tipe' => 'required|in:foto,video',
            'kategori' => 'required|in:kegiatan,acara',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|file|mimes:jpeg,png,jpg,webp,mp4,mov,avi|max:51200', // 50MB max
        ]);

        $data = $request->only(['judul', 'tipe', 'kategori', 'deskripsi']);

        // Jika status sebelumnya revisi/ditolak, dan user mengedit, status otomatis kembali ke 'menunggu'
        if (in_array($galeri->status, ['revisi', 'ditolak'])) {
            $data['status'] = 'menunggu';

            // ============================================
            // TRACKING NOTIFIKASI: Hapus galeri ini dari daftar yang sudah dilihat
            // karena statusnya kembali ke 'menunggu'
            // ============================================
            $viewedIds = Session::get('viewed_gallery_ids_guru', []);
            $viewedIds = array_diff($viewedIds, [$galeri->id]); // Hapus ID ini
            Session::put('viewed_gallery_ids_guru', array_values($viewedIds)); // Re-index array
        }

        if ($request->hasFile('file')) {
            if ($galeri->file_path) {
                Storage::disk('public')->delete($galeri->file_path);
            }
            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();
            $filename = 'gallery_' . time() . '_' . Str::slug($request->judul) . '.' . $extension;
            $path = $file->storeAs('gallery', $filename, 'public');
            $data['file_path'] = $path;
        }

        $galeri->update($data);

        // 🔥 TAMBAHIN INI - KIRIM FCM KE KEPSEK (jika status berubah ke menunggu)
        if (in_array($galeri->status, ['revisi', 'ditolak'])) {
            try {
                $fcmService = new \App\Services\FcmService();
                $kepseks = User::where('role', 'kepsek')
                    ->whereNotNull('fcm_token')
                    ->pluck('fcm_token')
                    ->toArray();

                if (!empty($kepseks)) {
                    $fcmService->sendToMultipleUsers(
                        $kepseks,
                        'Gallery Diupdate & Menunggu Review 🎨',
                        "Gallery '{$galeri->judul}' telah diperbarui oleh " . Auth::user()->nama,
                        [
                            'type' => 'gallery_resubmission',
                            'gallery_id' => (string) $galeri->id,
                            'status' => 'menunggu',
                            'source' => 'web_guru',
                        ]
                    );
                }
            } catch (\Exception $e) {
                \Log::error('FCM notification gagal (gallery resubmission): ' . $e->getMessage());
            }
        }

        return response()->json([
            'message' => 'Data galeri berhasil diperbarui' . (in_array($galeri->status, ['revisi', 'ditolak']) ? ' dan menunggu persetujuan kembali!' : '!')
        ]);
    }

    public function destroy(Galeri $galeri)
    {
        // Pastikan hanya pemilik galeri yang bisa menghapus
        if ($galeri->user_id !== Auth::id()) {
            abort(403, 'Akses Ditolak.');
        }

        // ============================================
        // TRACKING NOTIFIKASI: Hapus galeri ini dari daftar yang sudah dilihat
        // ============================================
        $viewedIds = Session::get('viewed_gallery_ids_guru', []);
        $viewedIds = array_diff($viewedIds, [$galeri->id]);
        Session::put('viewed_gallery_ids_guru', array_values($viewedIds));

        // Hapus file fisik jika ada
        if ($galeri->file_path && Storage::disk('public')->exists($galeri->file_path)) {
            Storage::disk('public')->delete($galeri->file_path);
        }

        // Hapus permanen dari database
        $galeri->forceDelete();

        return response()->json([
            'message' => 'Data galeri berhasil dihapus permanen.'
        ]);
    }
}
