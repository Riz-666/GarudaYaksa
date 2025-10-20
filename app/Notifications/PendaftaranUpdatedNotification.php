<?php

namespace App\Notifications;

use App\Models\Pendaftaran;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PendaftaranUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $pendaftaran;
    protected $oldStatus;
    protected $newStatus;

    public function __construct(Pendaftaran $pendaftaran, $oldStatus, $newStatus)
    {
        $this->pendaftaran = $pendaftaran;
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
            'diajukan' => 'Diajukan',
            'diproses' => 'Sedang Diproses',
            'diterima' => 'Diterima',
        ];

        return [
            'type' => 'pendaftaran_updated',
            'title' => 'Status Pendaftaran Diperbarui',
            'message' => "Status pendaftaran {$this->pendaftaran->no_pendaftaran} telah berubah dari {$statusLabels[$this->oldStatus]} menjadi {$statusLabels[$this->newStatus]}",
            'pendaftaran_id' => $this->pendaftaran->id,
            'no_pendaftaran' => $this->pendaftaran->no_pendaftaran,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'action_url' => route('ortu.status', $this->pendaftaran->id),
            'icon' => 'fas fa-file-alt',
            'icon_color' => 'text-info',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
