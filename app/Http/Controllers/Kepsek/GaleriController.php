<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Notifications\GalleryStatusUpdatedNotification;
use Illuminate\Http\Request;
use App\Services\FcmService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    public function index(Request $request)
    {
        $query = Galeri::query();

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%")
                ->orWhere('deskripsi', 'like', "%{$search}%");
        }

        // Filter tipe
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // --- Tambahkan filter khusus untuk kepsek ---
        if (auth()->user()->role === 'kepsek') {
            $query->whereIn('status', ['menunggu', 'disetujui']);
        }
        // --- /Tambahkan filter khusus untuk kepsek ---

        // Urutkan berdasarkan created_at (desc)
        $galleries = $query->orderBy('created_at', 'desc')
                        ->paginate(12);

        $totalFoto = Galeri::where('tipe', 'foto')->count();
        $totalVideo = Galeri::where('tipe', 'video')->count();
        $totalDisetujui = Galeri::where('status', 'disetujui')->count();
        $totalMenunggu = Galeri::where('status', 'menunggu')->count();

        return view('kepsek.gallery.gallery', compact(
            'galleries',
            'totalFoto',
            'totalVideo',
            'totalDisetujui',
            'totalMenunggu'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tipe' => 'required|in:foto,video',
            'kategori' => 'required|in:kegiatan,fasilitas,acara',
            'deskripsi' => 'nullable|string',
            'file' => 'required|file|mimes:jpeg,png,jpg,webp,mp4,mov,avi|max:51200',
        ]);

        $data = $request->only(['judul', 'tipe', 'kategori', 'deskripsi']);
        $data['user_id'] = auth()->id();

        // OTOMATIS SET STATUS DISETUJUI untuk Kepsek
        $data['status'] = 'disetujui';

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();
            $filename = 'gallery_' . time() . '_' . Str::slug($request->judul) . '.' . $extension;
            $path = $file->storeAs('gallery', $filename, 'public');
            $data['file_path'] = $path;
        }

        Galeri::create($data);

        return response()->json([
            'message' => 'Data galeri berhasil ditambahkan dan langsung disetujui!'
        ]);
    }

    public function show(Galeri $gallery)
    {
        return view('kepsek.gallery.detail', compact('gallery'));
    }

    public function edit(Galeri $galeri)
    {
        return view('kepsek.gallery.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
{
    // Validasi dasar untuk status
    $request->validate([
        'status' => 'required|in:menunggu,disetujui,revisi,ditolak',
    ]);

    // Simpan status lama untuk notifikasi
    $oldStatus = $galeri->status;

    // Cek apakah user adalah kepsek dan bukan pemilik galeri ini
    $isKepsekBukanPemilik = auth()->user()->role === 'kepsek' && auth()->id() !== $galeri->user_id;

    // ✅ TAMBAHKAN: Cek apakah kepsek adalah pemilik
    $isKepsekPemilik = auth()->user()->role === 'kepsek' && auth()->id() === $galeri->user_id;

    if ($isKepsekBukanPemilik) {
        // Validasi tambahan jika status revisi/ditolak
        if (in_array($request->status, ['revisi', 'ditolak'])) {
            $request->validate([
                'deskripsi' => 'required|string|max:65535',
            ]);
        }

        // Hanya update status dan deskripsi (catatan) sesuai logika baru
        $data = [
            'status' => $request->status,
        ];

        // Atur deskripsi berdasarkan status
        if (in_array($request->status, ['revisi', 'ditolak'])) {
            $data['deskripsi'] = $request->deskripsi;
        } else {
            $data['deskripsi'] = '';
        }

        $galeri->update($data);
    } else {
        // Validasi untuk pemilik galeri
        $request->validate([
            'judul' => 'required|string|max:255',
            'tipe' => 'required|in:foto,video',
            'kategori' => 'required|in:kegiatan,fasilitas,acara',
            'deskripsi' => 'nullable|string',
            'file' => 'nullable|file|mimes:jpeg,png,jpg,webp,mp4,mov,avi|max:51200',
        ]);

        $data = $request->only(['judul', 'tipe', 'kategori', 'deskripsi', 'status']);

        // TAMBAHKAN: Jika kepsek edit miliknya sendiri, otomatis disetujui
        if ($isKepsekPemilik) {
            $data['status'] = 'disetujui';
            $data['deskripsi'] = ''; // Kosongkan catatan jika ada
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
    }

    // Kirim notifikasi ke GURU yang upload konten ini
    if ($isKepsekBukanPemilik && $oldStatus !== $request->status) {
        $guru = $galeri->user;
        if ($guru) {
            $guru->notify(new GalleryStatusUpdatedNotification($galeri, $oldStatus, $request->status));

            // 🔥 TAMBAHIN INI - KIRIM FCM KE GURU
            try {
                $fcmService = new FcmService();
                if ($guru->fcm_token) {
                    $statusText = [
                        'menunggu' => 'Menunggu',
                        'disetujui' => 'Disetujui',
                        'revisi' => 'Perlu Revisi',
                        'ditolak' => 'Ditolak'
                    ];

                    $fcmService->sendToUser(
                        $guru->fcm_token,
                        'Status Gallery Diupdate 🎨',
                        "Gallery '{$galeri->judul}' telah {$statusText[$request->status]}",
                        [
                            'type' => 'gallery_status_updated',
                            'gallery_id' => (string) $galeri->id,
                            'old_status' => $oldStatus,
                            'new_status' => $request->status,
                            'source' => 'web',
                        ]
                    );
                }
            } catch (\Exception $e) {
                \Log::error('FCM notification gagal (gallery status update): ' . $e->getMessage());
            }
        }
    }

    return response()->json([
        'message' => 'Data galeri berhasil diperbarui!'
    ]);
}

    public function destroy(Galeri $galeri)
    {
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
