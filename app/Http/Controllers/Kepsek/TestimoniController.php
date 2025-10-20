<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestimoniController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimoni::with(['pendaftaran', 'approvedBy'])
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan status
        switch ($request->filter) {
            case 'menunggu':
                $query->whereNull('approved_at');
                break;
            case 'disetujui':
                $query->whereNotNull('approved_at');
                break;
            case 'featured':
                $query->where('is_featured', true);
                break;
        }

        // Search
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->whereHas('pendaftaran', function($sub) use ($request) {
                    $sub->where('nama_ayah', 'like', '%' . $request->search . '%')
                        ->orWhere('nama_ibu', 'like', '%' . $request->search . '%')
                        ->orWhere('nama_siswa', 'like', '%' . $request->search . '%'); // nama anak
                })
                ->orWhere('isi', 'like', '%' . $request->search . '%');
            });
        }

        $testimoni = $query->paginate(12);

        // Hitung statistik
        $totalTestimoni = Testimoni::count();
        $totalMenunggu = Testimoni::whereNull('approved_at')->count();
        $totalDisetujui = Testimoni::whereNotNull('approved_at')->count();
        $totalFeatured = Testimoni::where('is_featured', true)->count();

        return view('kepsek.testimoni.index', compact(
            'testimoni',
            'totalTestimoni',
            'totalMenunggu',
            'totalDisetujui',
            'totalFeatured'
        ));
    }

    public function show($id)
    {
        $testimoni = Testimoni::with(['pendaftaran', 'approvedBy'])->findOrFail($id);

        return view('kepsek.testimoni.detail', compact('testimoni'));
    }

    public function approve(Request $request, $id)
    {
        try {
            $testimoni = Testimoni::findOrFail($id);

            $testimoni->update([
                'approved_at' => now(),
                'disetujui_oleh' => Auth::id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Testimoni berhasil disetujui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyetujui testimoni'
            ], 500);
        }
    }

    public function toggleFeatured(Request $request, $id)
    {
        try {
            $testimoni = Testimoni::findOrFail($id);

            $testimoni->update([
                'is_featured' => !$testimoni->is_featured
            ]);

            $message = $testimoni->is_featured ?
                'Testimoni berhasil dijadikan unggulan' :
                'Testimoni berhasil dihapus dari unggulan';

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status unggulan'
            ], 500);
        }
    }

    public function destroy($id)
{
    try {
        $testimoni = Testimoni::withTrashed()->findOrFail($id);

        // Jika model Testimoni menggunakan SoftDeletes, gunakan forceDelete()
        $testimoni->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Testimoni berhasil dihapus permanen'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal menghapus testimoni: ' . $e->getMessage()
        ], 500);
    }
}
}
