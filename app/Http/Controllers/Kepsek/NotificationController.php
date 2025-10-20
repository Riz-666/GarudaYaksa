<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Testimoni;
use App\Models\Galeri;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class NotificationController extends Controller
{
    public function getNotifications()
    {
        \Log::info('NotificationController@getNotifications dipanggil oleh user: ' . auth()->id());

        $notifications = [
            'pendaftaran' => $this->getUnreadPendaftaranCount(),
            'testimoni' => $this->getUnreadTestimoniCount(),
            'gallery' => $this->getUnreadGalleryCount(),
            'pengguna' => $this->getUnreadPenggunaCount(), // TAMBAHAN BARU
        ];

        \Log::info('Notifikasi dihitung: ', $notifications);

        return response()->json($notifications);
    }

    private function getUnreadPendaftaranCount()
    {
        $lastViewed = Session::get('last_viewed_pendaftaran', now()->subDay());
        $count = Pendaftaran::where('created_at', '>', $lastViewed)->where('status', 'diajukan')->count();

        return $count;
    }

    private function getUnreadTestimoniCount()
    {
        $lastViewed = Session::get('last_viewed_testimoni', now()->subDay());
        $count = Testimoni::where('created_at', '>', $lastViewed)->whereNull('approved_at')->count();

        return $count;
    }

    private function getUnreadGalleryCount()
    {
        $lastViewed = Session::get('last_viewed_gallery', now()->subDay());
        $count = Galeri::where('created_at', '>', $lastViewed)->where('status', 'menunggu')->count();

        return $count;
    }

    private function getUnreadPenggunaCount()
    {
        $userId = auth()->id();
        $cacheKey = 'last_viewed_pengguna_' . $userId;
        $lastViewed = \Cache::get($cacheKey, now()->subDay());

        $count = User::where('role', 'ortu')->where('created_at', '>', $lastViewed)->count();

        return $count;
    }

    public function markAsRead(Request $request)
    {
        $type = $request->type;

        switch ($type) {
            case 'pendaftaran':
                Session::put('last_viewed_pendaftaran', now());
                break;
            case 'testimoni':
                Session::put('last_viewed_testimoni', now());
                break;
            case 'gallery':
                Session::put('last_viewed_gallery', now());
                break;
            case 'pengguna': // UBAH BAGIAN INI
                $userId = auth()->id();
                $cacheKey = 'last_viewed_pengguna_' . $userId;
                \Cache::put($cacheKey, now(), now()->addYear()); // Simpan 1 tahun
                break;
        }

        return response()->json(['success' => true]);
    }
}
