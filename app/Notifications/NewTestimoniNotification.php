<?php

namespace App\Notifications;

use App\Models\Testimoni;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class NewTestimoniNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $testimoni;

    public function __construct(Testimoni $testimoni)
    {
        $this->testimoni = $testimoni;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'new_testimoni',
            'title' => 'Testimoni Baru',
            'message' => "Testimoni baru dari " . ($this->testimoni->pendaftaran->nama_siswa ?? 'User'),
            'testimoni_id' => $this->testimoni->id,
            'nama_pemberi' => $this->testimoni->pendaftaran->nama_siswa ?? 'Unknown',
            'rating' => $this->testimoni->rating ?? 0,
            'action_url' => route('kepsek.testimoni.index'),
            'icon' => 'fas fa-star',
            'icon_color' => 'text-warning',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
