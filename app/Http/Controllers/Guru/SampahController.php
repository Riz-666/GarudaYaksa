<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\GuruStaff;
use App\Models\KalenderAcara;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SampahController extends Controller
{
    public function index()
    {
        $stats = [
            'staff' => GuruStaff::onlyTrashed()->count(),
            'kalender' => KalenderAcara::onlyTrashed()->count(),
        ];
        $stats['total'] = array_sum($stats);

        return view('guru.sampah.index', compact('stats'));
    }

    /**
     * Helper: Generate warna avatar berdasarkan hash nama
     */
    private function getAvatarColor($nama)
    {
        $colors = [
            '#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', '#98D8C8',
            '#F7DC6F', '#BB8FCE', '#85C1E2', '#F8B739', '#52B788'
        ];

        // Hash nama untuk mendapatkan index konsisten
        $index = abs(crc32($nama)) % count($colors);
        return $colors[$index];
    }

    /**
     * Helper: Generate inisial dari nama
     */
    private function getInitials($nama)
    {
        $words = explode(' ', trim($nama));
        $initials = '';

        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper($word[0]);
            }
            if (strlen($initials) >= 2) break;
        }

        return substr($initials, 0, 2) ?: 'N/A';
    }

    public function getStaff()
    {
        $data = GuruStaff::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get()
            ->map(function ($item) {
                $nama = $item->nama;
                $initials = $this->getInitials($nama);
                $bgColor = $this->getAvatarColor($nama);

                // Jika ada foto, gunakan foto; jika tidak, gunakan avatar inisial
                if ($item->foto && Storage::disk('public')->exists($item->foto)) {
                    $fotoHtml = '<img src="' . asset('storage/' . $item->foto) . '" class="avatar-sm" alt="' . $nama . '" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">';
                } else {
                    // Avatar dengan inisial
                    $fotoHtml = '<div class="avatar-initials" style="
                        width: 40px;
                        height: 40px;
                        border-radius: 50%;
                        background-color: ' . $bgColor . ';
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: white;
                        font-weight: bold;
                        font-size: 14px;
                    ">' . $initials . '</div>';
                }

                return [
                    'id' => $item->id,
                    'nama' => $nama,
                    'jabatan' => $item->jabatan,
                    'kualifikasi' => $item->kualifikasi ?? '-',
                    'foto' => $fotoHtml,
                    'deleted_at' => $item->deleted_at->format('d/m/Y H:i'),
                ];
            });

        return response()->json($data);
    }

    public function getKalender()
    {
        $data = KalenderAcara::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'judul_acara' => $item->judul_acara,
                    'lokasi' => $item->lokasi,
                    'tanggal_mulai' => $item->tanggal_mulai->format('d/m/Y H:i'),
                    'tanggal_selesai' => $item->tanggal_selesai->format('d/m/Y H:i'),
                    'warna_label' => $item->warna_label,
                    'deleted_at' => $item->deleted_at->format('d/m/Y H:i'),
                ];
            });

        return response()->json($data);
    }

    public function restoreStaff($id)
    {
        try {
            $staff = GuruStaff::onlyTrashed()->findOrFail($id);

            if ($staff->foto) {
                $oldPath = 'guru_staff/trash/' . basename($staff->foto);
                $newPath = 'guru_staff/' . basename($staff->foto);

                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->move($oldPath, $newPath);
                    $staff->foto = $newPath;
                    $staff->save();
                }
            }

            $staff->restore();

            return response()->json([
                'success' => true,
                'message' => 'Data guru/staff berhasil dikembalikan',
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal mengembalikan data: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function restoreKalender($id)
    {
        try {
            $kalender = KalenderAcara::onlyTrashed()->findOrFail($id);
            $kalender->restore();
            return response()->json(['success' => true, 'message' => 'Data kalender acara berhasil dikembalikan']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal mengembalikan data: ' . $e->getMessage()], 500);
        }
    }

    public function forceDeleteStaff($id)
    {
        try {
            $staff = GuruStaff::onlyTrashed()->findOrFail($id);

            if ($staff->foto) {
                $filename = basename($staff->foto);
                $fotoPathUtama = 'guru_staff/' . $filename;
                $fotoPathTrash = 'guru_staff/trash/' . $filename;

                if (Storage::disk('public')->exists($fotoPathUtama)) {
                    Storage::disk('public')->delete($fotoPathUtama);
                }
                if (Storage::disk('public')->exists($fotoPathTrash)) {
                    Storage::disk('public')->delete($fotoPathTrash);
                }
            }

            $staff->forceDelete();
            return response()->json(['success' => true, 'message' => 'Data guru/staff berhasil dihapus permanen']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data: ' . $e->getMessage()], 500);
        }
    }

    public function forceDeleteKalender($id)
    {
        try {
            $kalender = KalenderAcara::onlyTrashed()->findOrFail($id);
            $kalender->forceDelete();
            return response()->json(['success' => true, 'message' => 'Data kalender acara berhasil dihapus permanen']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data: ' . $e->getMessage()], 500);
        }
    }

    public function emptyTrash($type)
    {
        try {
            DB::beginTransaction();

            switch ($type) {
                case 'staff':
                    $items = GuruStaff::onlyTrashed()->get();
                    foreach ($items as $item) {
                        if ($item->foto) {
                            $filename = basename($item->foto);
                            $fotoPathUtama = 'guru_staff/' . $filename;
                            $fotoPathTrash = 'guru_staff/trash/' . $filename;

                            if (Storage::disk('public')->exists($fotoPathUtama)) {
                                Storage::disk('public')->delete($fotoPathUtama);
                            }
                            if (Storage::disk('public')->exists($fotoPathTrash)) {
                                Storage::disk('public')->delete($fotoPathTrash);
                            }
                        }
                    }
                    GuruStaff::onlyTrashed()->forceDelete();
                    break;

                case 'kalender':
                    KalenderAcara::onlyTrashed()->forceDelete();
                    break;

                default:
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Tipe tidak valid'], 400);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Sampah berhasil dikosongkan']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal mengosongkan sampah: ' . $e->getMessage()], 500);
        }
    }

    public function emptyAllTrash()
    {
        try {
            DB::beginTransaction();

            $staff = GuruStaff::onlyTrashed()->get();
            foreach ($staff as $item) {
                if ($item->foto) {
                    $filename = basename($item->foto);
                    $fotoPathUtama = 'guru_staff/' . $filename;
                    $fotoPathTrash = 'guru_staff/trash/' . $filename;

                    if (Storage::disk('public')->exists($fotoPathUtama)) {
                        Storage::disk('public')->delete($fotoPathUtama);
                    }
                    if (Storage::disk('public')->exists($fotoPathTrash)) {
                        Storage::disk('public')->delete($fotoPathTrash);
                    }
                }
            }
            GuruStaff::onlyTrashed()->forceDelete();

            KalenderAcara::onlyTrashed()->forceDelete();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Semua sampah berhasil dikosongkan']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal mengosongkan semua sampah: ' . $e->getMessage()], 500);
        }
    }
}
