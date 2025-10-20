<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class GalleryVideoController extends Controller
{
    /**
     * Display a listing of the gallery.
     */
    public function index(Request $request)
    {
        // Ambil site setting untuk judul dll
        $siteSetting = SiteSetting::first();

        // Query dasar - hanya ambil yang disetujui
        $query = Galeri::where('status', 'disetujui')
            ->where('tipe', 'video')
            ->with('user') // Eager loading user
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan kategori jika ada
        if ($request->has('kategori') && $request->kategori != 'semua') {
            $query->where('kategori', $request->kategori);
        }

        // Filter berdasarkan tipe jika ada
        if ($request->has('tipe') && $request->tipe != 'semua') {
            $query->where('tipe', $request->tipe);
        }

        // Search berdasarkan judul atau deskripsi
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Ambil data gallery
        $galleries = $query->get();

        // Jika request AJAX (untuk filter), return JSON
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'galleries' => $galleries
            ]);
        }

        // Return view
        return view('gallery.video.video', compact('galleries', 'siteSetting'));
    }

    /**
     * Display the specified gallery item.
     */
    public function show($id)
    {
        $siteSetting = SiteSetting::first();

        $gallery = Galeri::where('status', 'disetujui')
            ->with('user')
            ->findOrFail($id);

        // Ambil gallery terkait (kategori sama, exclude current)
        $relatedGalleries = Galeri::where('status', 'disetujui')
            ->where('kategori', $gallery->kategori)
            ->where('id', '!=', $id)
            ->limit(6)
            ->get();

        return view('gallery.video.show', compact('gallery', 'relatedGalleries', 'siteSetting'));
    }

    /**
     * Get galleries by category (for AJAX request).
     */
    public function getByCategory(Request $request)
    {
        $kategori = $request->kategori;

        $query = Galeri::where('status', 'disetujui')
            ->with('user')
            ->orderBy('created_at', 'desc');

        if ($kategori != 'semua') {
            $query->where('kategori', $kategori);
        }

        $galleries = $query->get();

        return response()->json([
            'success' => true,
            'galleries' => $galleries,
            'count' => $galleries->count()
        ]);
    }

    /**
     * Search galleries (for AJAX request).
     */
    public function search(Request $request)
    {
        $search = $request->search;

        $galleries = Galeri::where('status', 'disetujui')
            ->where(function($query) use ($search) {
                $query->where('judul', 'like', "%{$search}%")
                      ->orWhere('deskripsi', 'like', "%{$search}%");
            })
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'galleries' => $galleries,
            'count' => $galleries->count()
        ]);
    }

    /**
     * Get gallery statistics (optional - untuk dashboard admin).
     */
    public function statistics()
    {
        $stats = [
            'total' => Galeri::count(),
            'disetujui' => Galeri::where('status', 'disetujui')->count(),
            'menunggu' => Galeri::where('status', 'menunggu')->count(),
            'revisi' => Galeri::where('status', 'revisi')->count(),
            'ditolak' => Galeri::where('status', 'ditolak')->count(),
            'foto' => Galeri::where('tipe', 'foto')->count(),
            'video' => Galeri::where('tipe', 'video')->count(),
            'by_kategori' => [
                'kegiatan' => Galeri::where('kategori', 'kegiatan')->count(),
                'fasilitas' => Galeri::where('kategori', 'fasilitas')->count(),
                'acara' => Galeri::where('kategori', 'acara')->count(),
            ]
        ];

        return response()->json($stats);
    }
}
