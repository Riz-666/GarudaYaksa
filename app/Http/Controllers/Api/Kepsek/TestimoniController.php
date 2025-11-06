<?php

namespace App\Http\Controllers\Api\Kepsek;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TestimoniController extends Controller
{
    /**
     * Display a listing of testimoni.
     */
    public function index(Request $request)
    {
        try {
            $query = DB::table('testimoni')
                ->select([
                    'testimoni.id',
                    'testimoni.isi',
                    'testimoni.is_featured',
                    'testimoni.approved_at',
                    'testimoni.disetujui_oleh',
                    'testimoni.created_at',
                    'testimoni.updated_at',
                ])
                ->leftJoin('pendaftaran', 'testimoni.pendaftaran_id', '=', 'pendaftaran.id')
                ->addSelect([
                    'pendaftaran.nama_siswa',
                    'pendaftaran.nama_ayah',
                    'pendaftaran.nama_ibu',
                ]);

            // Filter berdasarkan status
            if ($request->filled('filter')) {
                switch ($request->filter) {
                    case 'menunggu':
                        $query->whereNull('testimoni.approved_at');
                        break;
                    case 'disetujui':
                        $query->whereNotNull('testimoni.approved_at');
                        break;
                    case 'featured':
                        $query->where('testimoni.is_featured', true);
                        break;
                }
            }

            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('testimoni.isi', 'like', "%{$search}%")
                      ->orWhere('pendaftaran.nama_siswa', 'like', "%{$search}%")
                      ->orWhere('pendaftaran.nama_ayah', 'like', "%{$search}%")
                      ->orWhere('pendaftaran.nama_ibu', 'like', "%{$search}%");
                });
            }

            // Pagination
            $perPage = $request->input('per_page', 12);
            $page = $request->input('page', 1);

            $total = $query->count();
            $lastPage = ceil($total / $perPage);

            $items = $query
                ->orderBy('testimoni.created_at', 'desc')
                ->offset(($page - 1) * $perPage)
                ->limit($perPage)
                ->get();

            // Format data
            $result = [];
            foreach ($items as $item) {
                $result[] = [
                    'id' => $item->id,
                    'isi' => $item->isi,
                    'is_featured' => (bool) $item->is_featured,
                    'approved_at' => $item->approved_at,
                    'disetujui_oleh' => $item->disetujui_oleh,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at,
                    'pendaftaran' => [
                        'nama_siswa' => $item->nama_siswa ?? '-',
                        'nama_ayah' => $item->nama_ayah ?? '-',
                        'nama_ibu' => $item->nama_ibu ?? '-',
                    ],
                ];
            }

            // Statistics
            $statistics = [
                'total_testimoni' => DB::table('testimoni')->count(),
                'total_menunggu' => DB::table('testimoni')->whereNull('approved_at')->count(),
                'total_disetujui' => DB::table('testimoni')->whereNotNull('approved_at')->count(),
                'total_featured' => DB::table('testimoni')->where('is_featured', true)->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'testimoni' => $result,
                    'pagination' => [
                        'current_page' => (int) $page,
                        'last_page' => (int) $lastPage,
                        'per_page' => (int) $perPage,
                        'total' => (int) $total,
                    ],
                    'statistics' => $statistics,
                ],
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in TestimoniController@index: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memuat testimoni.',
            ], 500);
        }
    }

    /**
     * Approve a testimoni.
     */
    public function approve($id)
    {
        try {
            $testimoni = DB::table('testimoni')->where('id', $id)->first();
            if (!$testimoni) {
                return response()->json([
                    'success' => false,
                    'message' => 'Testimoni tidak ditemukan',
                ], 404);
            }

            DB::table('testimoni')->where('id', $id)->update([
                'approved_at' => now(),
                'disetujui_oleh' => auth()->id(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Testimoni berhasil disetujui',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in TestimoniController@approve: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyetujui testimoni.',
            ], 500);
        }
    }

    /**
     * Toggle featured status.
     */
    public function toggleFeatured($id)
    {
        try {
            $testimoni = DB::table('testimoni')->where('id', $id)->first();
            if (!$testimoni) {
                return response()->json([
                    'success' => false,
                    'message' => 'Testimoni tidak ditemukan',
                ], 404);
            }

            $newStatus = !$testimoni->is_featured;

            DB::table('testimoni')->where('id', $id)->update([
                'is_featured' => $newStatus,
                'updated_at' => now(),
            ]);

            $message = $newStatus
                ? 'Testimoni berhasil dijadikan unggulan'
                : 'Testimoni berhasil dihapus dari unggulan';

            return response()->json([
                'success' => true,
                'message' => $message,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in TestimoniController@toggleFeatured: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status unggulan.',
            ], 500);
        }
    }

    /**
     * Permanently delete a testimoni.
     */
    public function destroy($id)
    {
        try {
            $testimoni = DB::table('testimoni')->where('id', $id)->first();
            if (!$testimoni) {
                return response()->json([
                    'success' => false,
                    'message' => 'Testimoni tidak ditemukan',
                ], 404);
            }

            DB::table('testimoni')->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Testimoni berhasil dihapus permanen',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in TestimoniController@destroy: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus testimoni.',
            ], 500);
        }
    }
}
