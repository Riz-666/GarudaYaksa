<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\User;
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
            'pendaftaran' => Pendaftaran::onlyTrashed()->count(),
            'users' => User::onlyTrashed()->where('role', '!=', 'kepsek')->count(),
            'staff' => GuruStaff::onlyTrashed()->count(),
            'kalender' => KalenderAcara::onlyTrashed()->count(),
        ];
        $stats['total'] = array_sum($stats);

        return view('kepsek.sampah.index', compact('stats'));
    }

    public function getPendaftaran()
    {
        $data = Pendaftaran::onlyTrashed()
            ->with(['user'])
            ->orderBy('deleted_at', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'no_pendaftaran' => $item->no_pendaftaran,
                    'nama_siswa' => $item->nama_siswa,
                    'program_name' => $item->program_name,
                    'tahun_ajaran' => $item->tahun_ajaran,
                    'status' => $item->status,
                    'deleted_at' => $item->deleted_at->format('d/m/Y H:i'),
                ];
            });

        return response()->json($data);
    }

    public function getUsers()
    {
        $data = User::onlyTrashed()
            ->where('role', '!=', 'kepsek')
            ->orderBy('deleted_at', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'nama' => $item->nama,
                    'email' => $item->email,
                    'role' => ucfirst($item->role),
                    'no_hp' => $item->no_hp ?? '-',
                    'deleted_at' => $item->deleted_at->format('d/m/Y H:i'),
                ];
            });

        return response()->json($data);
    }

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

    // RESTORE METHODS
    public function restorePendaftaran($id)
    {
        try {
            $pendaftaran = Pendaftaran::onlyTrashed()->findOrFail($id);
            $pendaftaran->restore();
            return response()->json(['success' => true, 'message' => 'Data pendaftaran berhasil dikembalikan']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal mengembalikan data: ' . $e->getMessage()], 500);
        }
    }

    public function restoreUser($id)
    {
        try {
            $user = User::onlyTrashed()->findOrFail($id);
            $user->restore();
            return response()->json(['success' => true, 'message' => 'Data pengguna berhasil dikembalikan']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal mengembalikan data: ' . $e->getMessage()], 500);
        }
    }

    public function restoreStaff($id)
    {
        try {
            $staff = GuruStaff::onlyTrashed()->findOrFail($id);

            // Jika ada foto, pindahkan dari trash ke folder utama
            if ($staff->foto) {
                // Path lama di trash (relatif ke disk 'public')
                $oldPath = 'guru_staff/trash/' . basename($staff->foto);
                // Path baru di folder utama
                $newPath = 'guru_staff/' . basename($staff->foto);

                // Cek apakah file ada di trash
                if (Storage::disk('public')->exists($oldPath)) {
                    // Pindahkan file
                    Storage::disk('public')->move($oldPath, $newPath);
                    // Update path di database agar sesuai folder baru
                    $staff->foto = $newPath;
                    $staff->save(); // Simpan perubahan path
                }
            }

            // Lakukan restore model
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

    // FORCE DELETE METHODS
    public function forceDeletePendaftaran($id)
    {
        try {
            DB::beginTransaction();

            $pendaftaran = Pendaftaran::onlyTrashed()->findOrFail($id);

            // Hapus folder pendaftaran beserta semua file di dalamnya
            $folderPath = 'private/pendaftaran/' . $pendaftaran->id;
            if (Storage::exists($folderPath)) {
                Storage::deleteDirectory($folderPath);
            }

            // Hapus relasi
            if ($pendaftaran->dokumen) {
                $pendaftaran->dokumen()->forceDelete();
            }
            if ($pendaftaran->testimoni) {
                $pendaftaran->testimoni()->forceDelete();
            }

            $pendaftaran->forceDelete();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data pendaftaran berhasil dihapus permanen']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menghapus data: ' . $e->getMessage()], 500);
        }
    }

    public function forceDeleteUser($id)
    {
        try {
            $user = User::onlyTrashed()->findOrFail($id);

            if ($user->role === 'kepsek') {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Tidak dapat menghapus akun kepala sekolah',
                    ],
                    403,
                );
            }

            DB::beginTransaction();

            // 1. Hapus semua pendaftaran milik user ini (termasuk relasinya)
            $pendaftarans = Pendaftaran::onlyTrashed()->where('user_id', $user->id)->get();
            foreach ($pendaftarans as $p) {
                // Hapus folder dokumen pendaftaran
                $folderPath = 'private/pendaftaran/' . $p->id;
                if (Storage::exists($folderPath)) {
                    Storage::deleteDirectory($folderPath);
                }
                // Hapus relasi
                if ($p->dokumen) {
                    $p->dokumen()->forceDelete();
                }
                if ($p->testimoni) {
                    $p->testimoni()->forceDelete();
                }
                $p->forceDelete();
            }

            // 2. Hapus testimoni langsung yang dibuat user (jika ada)
            \App\Models\Testimoni::where('user_id', $user->id)->forceDelete();

            // 3. Hapus dokumen pribadi user (jika ada model terpisah)
            // Contoh: jika ada model `UserProfile` atau `UserDocument`
            // UserDocument::where('user_id', $user->id)->forceDelete();

            // 4. Hapus file avatar/foto profil user (jika disimpan terpisah)
            // Misal: jika user upload foto ke `public/storage/profiles/...`
            // if ($user->foto_profil) {
            //     Storage::disk('public')->delete($user->foto_profil);
            // }

            // 5. Baru hapus user
            $user->forceDelete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data pengguna dan semua data terkait berhasil dihapus permanen',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Gagal menghapus data: ' . $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function forceDeleteStaff($id)
    {
        try {
            $staff = GuruStaff::onlyTrashed()->findOrFail($id);

            // Hapus foto dari folder trash
            if ($staff->foto) {
                $fotoPath = str_replace('guru_staff/', 'guru_staff/trash/', $staff->foto);
                if (Storage::disk('public')->exists($fotoPath)) {
                    Storage::disk('public')->delete($fotoPath);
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

    // EMPTY TRASH METHODS
    public function emptyTrash($type)
    {
        try {
            DB::beginTransaction();

            switch ($type) {
                case 'pendaftaran':
                    $items = Pendaftaran::onlyTrashed()->get();
                    foreach ($items as $item) {
                        // Hapus folder pendaftaran
                        $folderPath = 'private/pendaftaran/' . $item->id;
                        if (Storage::exists($folderPath)) {
                            Storage::deleteDirectory($folderPath);
                        }
                        if ($item->dokumen) {
                            $item->dokumen()->forceDelete();
                        }
                        if ($item->testimoni) {
                            $item->testimoni()->forceDelete();
                        }
                    }
                    Pendaftaran::onlyTrashed()->forceDelete();
                    break;

                case 'users':
                    User::onlyTrashed()->where('role', '!=', 'kepsek')->forceDelete();
                    break;

                case 'staff':
                    $items = GuruStaff::onlyTrashed()->get();
                    foreach ($items as $item) {
                        if ($item->foto) {
                            $filename = basename($item->foto);
                            $fotoPath = str_replace('guru_staff/', 'guru_staff/trash/', $item->foto);
                            if (Storage::disk('public')->exists($fotoPath)) {
                                Storage::disk('public')->delete($fotoPath);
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

            // Pendaftaran
            $pendaftarans = Pendaftaran::onlyTrashed()->get();
            foreach ($pendaftarans as $item) {
                $folderPath = 'private/pendaftaran/' . $item->id;
                if (Storage::exists($folderPath)) {
                    Storage::deleteDirectory($folderPath);
                }
                if ($item->dokumen) {
                    $item->dokumen()->forceDelete();
                }
                if ($item->testimoni) {
                    $item->testimoni()->forceDelete();
                }
            }
            Pendaftaran::onlyTrashed()->forceDelete();

            // Users
            User::onlyTrashed()->where('role', '!=', 'kepsek')->forceDelete();

            // Staff
            $staff = GuruStaff::onlyTrashed()->get();
            foreach ($staff as $item) {
                if ($item->foto) {
                    $filename = basename($item->foto);
                    $fotoPath = str_replace('guru_staff/', 'guru_staff/trash/', $item->foto);
                    if (Storage::disk('public')->exists($fotoPath)) {
                        Storage::disk('public')->delete($fotoPath);
                    }
                }
            }
            GuruStaff::onlyTrashed()->forceDelete();

            // Kalender
            KalenderAcara::onlyTrashed()->forceDelete();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Semua sampah berhasil dikosongkan']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal mengosongkan semua sampah: ' . $e->getMessage()], 500);
        }
    }
}
