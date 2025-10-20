<?php

namespace App\Notifications;

use App\Models\Galeri;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class GallerySubmissionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $gallery;

    public function __construct(Galeri $gallery)
    {
        $this->gallery = $gallery;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'gallery_submission',
            'title' => 'Pengajuan Konten Gallery Baru',
            'message' => "Guru {$this->gallery->user->nama} mengajukan konten '{$this->gallery->judul}' untuk disetujui",
            'gallery_id' => $this->gallery->id,
            'judul' => $this->gallery->judul,
            'kategori' => $this->gallery->kategori,
            'guru_nama' => $this->gallery->user->nama,
            'action_url' => route('kepsek.gallery.index'),
            'icon' => 'fas fa-images',
            'icon_color' => 'text-info',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
