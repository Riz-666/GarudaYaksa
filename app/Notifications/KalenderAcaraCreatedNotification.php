<?php

namespace App\Notifications;

use App\Models\KalenderAcara;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class KalenderAcaraCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $kalender;

    public function __construct(KalenderAcara $kalender)
    {
        $this->kalender = $kalender;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'kalender_acara_created',
            'title' => 'Acara Baru Ditambahkan',
            'message' => "Acara baru '{$this->kalender->judul_acara}' telah ditambahkan pada " . $this->kalender->tanggal_mulai_formatted,
            'kalender_id' => $this->kalender->id,
            'judul_acara' => $this->kalender->judul_acara,
            'tanggal_mulai' => $this->kalender->tanggal_mulai,
            'action_url' => route('ortu.kalender-acara.index'),
            'icon' => 'fas fa-calendar-plus',
            'icon_color' => 'text-success',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
