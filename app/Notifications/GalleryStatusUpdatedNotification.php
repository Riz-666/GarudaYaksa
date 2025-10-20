<?php

namespace App\Notifications;

use App\Models\Galeri;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class GalleryStatusUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $gallery;
    protected $oldStatus;
    protected $newStatus;

    public function __construct(Galeri $gallery, $oldStatus, $newStatus)
    {
        $this->gallery = $gallery;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        $statusLabels = [
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
        ];

        return [
            'type' => 'gallery_status_updated',
            'title' => 'Status Konten Gallery Diperbarui',
            'message' => "Konten '{$this->gallery->judul}' telah {$statusLabels[$this->newStatus]}",
            'gallery_id' => $this->gallery->id,
            'judul' => $this->gallery->judul,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'action_url' => route('guru.gallery.index'),
            'icon' => $this->newStatus === 'approved' ? 'fas fa-check-circle' : ($this->newStatus === 'rejected' ? 'fas fa-times-circle' : 'fas fa-clock'),
            'icon_color' => $this->newStatus === 'approved' ? 'text-success' : ($this->newStatus === 'rejected' ? 'text-danger' : 'text-warning'),
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
