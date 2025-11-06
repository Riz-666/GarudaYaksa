<?php

namespace App\Http\Controllers\Api\Kepsek;

use App\Http\Controllers\Controller;
use App\Services\FcmService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = DB::table('gallery')
                ->select(['id', 'judul', 'tipe', 'kategori', 'deskripsi', 'file_path', 'status', 'user_id', 'created_at', 'updated_at'])
                ->whereNull('deleted_at');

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

            $query->whereIn('status', ['menunggu', 'disetujui']);

            $perPage = $request->input('per_page', 12);
            $page = $request->input('page', 1);
            $total = $query->count();
            $lastPage = ceil($total / $perPage);

            $items = $query
                ->orderBy('created_at', 'desc')
                ->offset(($page - 1) * $perPage)
                ->limit($perPage)
                ->get();

            $items = $items
                ->map(function ($item) {
                    return (array) $item;
                })
                ->toArray();

            $statistics = [
                'total_foto' => DB::table('gallery')->where('tipe', 'foto')->whereNull('deleted_at')->count(),
                'total_video' => DB::table('gallery')->where('tipe', 'video')->whereNull('deleted_at')->count(),
                'total_disetujui' => DB::table('gallery')->where('status', 'disetujui')->whereNull('deleted_at')->count(),
                'total_menunggu' => DB::table('gallery')->where('status', 'menunggu')->whereNull('deleted_at')->count(),
            ];

            return response()->json(
                [
                    'success' => true,
                    'data' => [
                        'galleries' => $items,
                        'pagination' => [
                            'current_page' => (int) $page,
                            'last_page' => (int) $lastPage,
                            'per_page' => (int) $perPage,
                            'total' => (int) $total,
                        ],
                        'statistics' => $statistics,
                    ],
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error in GalleryController@index: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Terjadi kesalahan saat memuat gallery',
                ],
                500,
            );
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'tipe' => 'required|in:foto,video',
            'kategori' => 'required|in:kegiatan,fasilitas,acara',
            'deskripsi' => 'nullable|string',
            'file' => 'required|file|mimes:jpeg,png,jpg,webp,mp4,mov,avi|max:51200',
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

        try {
            $data = $request->only(['judul', 'tipe', 'kategori', 'deskripsi']);
            $data['user_id'] = auth()->id();
            $data['status'] = 'disetujui';

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $extension = $file->getClientOriginalExtension();
                $filename = 'gallery_' . time() . '_' . Str::slug($request->judul) . '.' . $extension;
                $path = $file->storeAs('gallery', $filename, 'public');
                $data['file_path'] = $path;
            }

            $id = DB::table('gallery')->insertGetId(
                array_merge($data, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]),
            );

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Gallery berhasil ditambahkan!',
                    'data' => ['id' => $id],
                ],
                201,
            );
        } catch (\Exception $e) {
            Log::error('Error in GalleryController@store: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal menambahkan gallery',
                ],
                500,
            );
        }
    }

    public function show($id)
    {
        try {
            $gallery = DB::table('gallery')->where('id', $id)->whereNull('deleted_at')->first();

            if (!$gallery) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Gallery tidak ditemukan',
                    ],
                    404,
                );
            }

            return response()->json(
                [
                    'success' => true,
                    'data' => (array) $gallery,
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error in GalleryController@show: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ],
                404,
            );
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:menunggu,disetujui,revisi,ditolak',
        ]);

        if ($validator->fails()) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Status tidak valid',
                    'errors' => $validator->errors(),
                ],
                422,
            );
        }

        try {
            // ✅ FIX: Ambil user dari request attributes (sudah di-set oleh middleware)
            $userId = $request->attributes->get('auth_user_id');
            $userRole = $request->attributes->get('auth_user_role');

            Log::info('✅ User ID from middleware: ' . $userId);
            Log::info('✅ User Role from middleware: ' . $userRole);

            if (!$userId || !$userRole) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Unauthorized - User data not found',
                    ],
                    401,
                );
            }

            $gallery = DB::table('gallery')->where('id', $id)->whereNull('deleted_at')->first();

            if (!$gallery) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Gallery tidak ditemukan',
                    ],
                    404,
                );
            }

            // ✅ FIX: Gunakan data dari middleware
            $isKepsekBukanPemilik = $userRole === 'kepsek' && $userId !== $gallery->user_id;

            Log::info('🔍 Gallery Owner: ' . $gallery->user_id);
            Log::info('🔍 Current User: ' . $userId);
            Log::info('🔍 Is Kepsek Bukan Pemilik: ' . ($isKepsekBukanPemilik ? 'true' : 'false'));

            if ($isKepsekBukanPemilik) {
                // Kepsek mengubah status gallery orang lain
                if (in_array($request->status, ['revisi', 'ditolak'])) {
                    $validator2 = Validator::make($request->all(), [
                        'deskripsi' => 'required|string|max:65535',
                    ]);

                    if ($validator2->fails()) {
                        return response()->json(
                            [
                                'success' => false,
                                'message' => 'Alasan wajib diisi',
                                'errors' => $validator2->errors(),
                            ],
                            422,
                        );
                    }
                }

                $updateData = [
                    'status' => $request->status,
                    'updated_at' => now(),
                ];

                if (in_array($request->status, ['revisi', 'ditolak'])) {
                    $updateData['deskripsi'] = $request->deskripsi;
                } else {
                    $updateData['deskripsi'] = null;
                }

                DB::table('gallery')->where('id', $id)->update($updateData);

                // ✅ Tambahan: Kirim notifikasi FCM ke guru pemilik gallery
                try {
                    $user = \App\Models\User::find($gallery->user_id);

                    if ($user && $user->fcm_token) {
                        $fcmService = new FcmService();
                        $statusText = [
                            'disetujui' => 'Disetujui',
                            'revisi' => 'Perlu Revisi',
                            'ditolak' => 'Ditolak',
                        ];

                        $fcmService->sendToUser($user->fcm_token, 'Status Gallery Diupdate', "Gallery '{$gallery->judul}' {$statusText[$request->status]}", [
                            'type' => 'gallery',
                            'gallery_id' => (string) $id,
                            'status' => $request->status,
                        ]);
                    }
                } catch (\Exception $e) {
                    \Log::error('Notifikasi FCM gagal: ' . $e->getMessage());
                }

                return response()->json(
                    [
                        'success' => true,
                        'message' => 'Status gallery berhasil diperbarui',
                    ],
                    200,
                );
            } else {
                // Kepsek mengubah gallery milik sendiri - tetap approved
                $updateData = [
                    'status' => 'disetujui',
                    'deskripsi' => null,
                    'updated_at' => now(),
                ];

                DB::table('gallery')->where('id', $id)->update($updateData);

                return response()->json(
                    [
                        'success' => true,
                        'message' => 'Gallery milik Anda tetap disetujui',
                    ],
                    200,
                );
            }
        } catch (\Exception $e) {
            Log::error('Error in GalleryController@update: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal memperbarui gallery: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function destroy($id)
    {
        try {
            $gallery = DB::table('gallery')->where('id', $id)->whereNull('deleted_at')->first();

            if (!$gallery) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Gallery tidak ditemukan',
                    ],
                    404,
                );
            }

            if ($gallery->file_path && Storage::disk('public')->exists($gallery->file_path)) {
                Storage::disk('public')->delete($gallery->file_path);
            }

            DB::table('gallery')->where('id', $id)->delete();

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Gallery berhasil dihapus',
                ],
                200,
            );
        } catch (\Exception $e) {
            Log::error('Error in GalleryController@destroy: ' . $e->getMessage());
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal menghapus gallery',
                ],
                500,
            );
        }
    }
}
