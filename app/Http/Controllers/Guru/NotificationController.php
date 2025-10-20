<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class NotificationController extends Controller
{
    public function markAsRead(Request $request)
    {
        $request->validate([
            'type' => 'required|in:pendaftaran,testimoni,gallery'
        ]);

        $type = $request->type;

        switch ($type) {
            case 'pendaftaran':
                Session::put('last_viewed_pendaftaran_guru', now());
                break;
            case 'testimoni':
                Session::put('last_viewed_testimoni_guru', now());
                break;
            case 'gallery':
                // Update timestamp terakhir kali view gallery
                Session::put('last_viewed_gallery_guru', now());

                // PENTING: Reset daftar ID galeri yang sudah dilihat
                // Ini akan membuat notifikasi muncul lagi hanya untuk galeri BARU yang statusnya berubah setelah ini
                Session::forget('viewed_gallery_ids_guru');

                break;
        }

        return response()->json(['success' => true]);
    }
}
