<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FasilitasController extends Controller
{
    public function index(Request $request)
    {
        $query = Fasilitas::query();

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_fasilitas', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
        }

        // Urutkan berdasarkan created_at (desc)
        $fasilitasList = $query->orderBy('created_at', 'desc')
                               ->paginate(12);

        // Hitung statistik (contoh)
        $totalFasilitas = $fasilitasList->total(); // Total keseluruhan, bukan per halaman

        return view('kepsek.fasilitas.fasilitas', compact(
            'fasilitasList',
            'totalFasilitas'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'deskripsi' => 'required|string', // Wajib karena kategori 'fasilitas'
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120', // 5MB max
        ]);

        $data = $request->only(['nama_fasilitas', 'deskripsi']);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $extension = $file->getClientOriginalExtension();
            $filename = 'fasilitas_' . time() . '_' . Str::slug($request->nama_fasilitas) . '.' . $extension;
            $path = $file->storeAs('fasilitas', $filename, 'public');
            $data['foto'] = $path;
        }

        Fasilitas::create($data);

        return response()->json([
            'message' => 'Data fasilitas berhasil ditambahkan!'
        ]);
    }

    public function show(Fasilitas $fasilitas)
    {
        return view('kepsek.fasilitas.detail', compact('fasilitas'));
    }

    public function edit(Fasilitas $fasilitas)
    {
        return view('kepsek.fasilitas.edit', compact('fasilitas'));
    }

    public function update(Request $request, Fasilitas $fasilitas)
    {
        $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120', // 5MB max
        ]);

        $data = $request->only(['nama_fasilitas', 'deskripsi']);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($fasilitas->foto && Storage::disk('public')->exists($fasilitas->foto)) {
                Storage::disk('public')->delete($fasilitas->foto);
            }

            $file = $request->file('foto');
            $extension = $file->getClientOriginalExtension();
            $filename = 'fasilitas_' . time() . '_' . Str::slug($request->nama_fasilitas) . '.' . $extension;
            $path = $file->storeAs('fasilitas', $filename, 'public');
            $data['foto'] = $path;
        }

        $fasilitas->update($data);

        return response()->json([
            'message' => 'Data fasilitas berhasil diperbarui!'
        ]);
    }

    public function destroy(Fasilitas $fasilitas)
    {
        // Hapus file fisik jika ada
        if ($fasilitas->foto && Storage::disk('public')->exists($fasilitas->foto)) {
            Storage::disk('public')->delete($fasilitas->foto);
        }

        // Hapus permanen dari database (atau gunakan soft delete jika diinginkan)
        $fasilitas->forceDelete();

        return response()->json([
            'message' => 'Data fasilitas berhasil dihapus permanen.'
        ]);
    }
}
