<?php

namespace App\Http\Controllers\ortu;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
// use App\Models\NotifikasiOrtu; // Tidak perlu diimpor lagi jika tidak pakai tabel notifikasi
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung formulir menunggu (misalnya, status 'diajukan')
        $formulirMenunggu = Pendaftaran::where('user_id', Auth::id())
            ->where('status', 'diajukan') // Sesuaikan dengan status yang menunjukkan "menunggu"
            ->count();

        // Hitung pendaftaran disetujui (misalnya, status 'disetujui' atau 'aktif')
        $pendaftaranDisetujui = Pendaftaran::where('user_id', Auth::id())
            ->where('status', 'diterima') // Sesuaikan dengan status yang menunjukkan "disetujui"
            ->count();

        // --- UPDATE BARIS INI: Ambil dari tabel pendaftaran ---
        // Contoh 1: Hitung pendaftaran yang statusnya menjadi 'disetujui' atau 'ditolak'
        // dan di-update dalam 7 hari terakhir (anggap sebagai notifikasi baru)
        $notifikasiBaru = Pendaftaran::where('user_id', Auth::id())
            ->whereIn('status', ['diproses','diterima', 'ditolak']) // Status yang dianggap sebagai notifikasi
            ->where('updated_at', '>', now()->subDays(7)) // Di-update dalam 7 hari terakhir
            ->count();

         // Ambil aktivitas terbaru berdasarkan pendaftaran
        $aktivitasTerbaru = Pendaftaran::where('user_id', Auth::id())
            ->orderBy('updated_at', 'desc') // Urutkan berdasarkan perubahan terbaru
            ->limit(5) // Ambil 5 terbaru
            ->get();

        // Format data aktivitas untuk ditampilkan
        $formattedActivities = $aktivitasTerbaru->map(function ($item) {
            $activity = [];
            // Tentukan deskripsi berdasarkan perubahan atau status
            if ($item->wasRecentlyCreated) { // Jika item baru dibuat dalam request ini (mungkin tidak berlaku di sini)
                $activity['title'] = 'Pendaftaran Dibuat';
                $activity['description'] = "Formulir pendaftaran untuk {$item->nama_siswa} berhasil dibuat.";
            } elseif ($item->isDirty('status')) { // Jika status berubah (butuh logika tambahan untuk mengetahui status sebelumnya)
                 // Misalnya, jika status sebelumnya 'diajukan' dan sekarang 'disetujui'
                 if ($item->getOriginal('status') === 'diajukan' && $item->status === 'disetujui') {
                     $activity['title'] = 'Pendaftaran Disetujui';
                     $activity['description'] = "Pendaftaran untuk {$item->nama_siswa} telah disetujui.";
                 } elseif ($item->getOriginal('status') === 'diajukan' && $item->status === 'ditolak') {
                     $activity['title'] = 'Pendaftaran Ditolak';
                     $activity['description'] = "Pendaftaran untuk {$item->nama_siswa} telah ditolak.";
                 } else {
                     $activity['title'] = 'Status Pendaftaran Berubah';
                     $activity['description'] = "Status pendaftaran untuk {$item->nama_siswa} berubah menjadi {$item->status}.";
                 }
            } else {
                // Jika hanya dibuat, tanpa perubahan status baru-baru ini
                $activity['title'] = 'Pendaftaran Diperbarui'; // Atau sesuaikan
                $activity['description'] = "Data pendaftaran untuk {$item->nama_siswa} diperbarui.";
            }
            $activity['timestamp'] = $item->updated_at->diffForHumans(); // Format waktu relatif
            return $activity;
        })->take(2); // Ambil hanya 2 item terbaru untuk ditampilkan di dashboard

        // Jika $formattedActivities kosong, tambahkan pesan default
        if ($formattedActivities->isEmpty()) {
             $formattedActivities = collect([
                 [
                     'title' => 'Belum Ada Aktivitas',
                     'description' => 'Anda belum memiliki aktivitas pendaftaran.',
                     'timestamp' => 'Baru saja'
                 ]
             ]);
        }

        // Kirim semua data ke view
        return view('ortu.dashboard', compact(
            'formulirMenunggu',
            'pendaftaranDisetujui',
            'notifikasiBaru', // Sekarang mengambil dari tabel pendaftaran
            'formattedActivities'
        ));
    }
}
