<?php

namespace App\Notifications;

use App\Models\Pendaftaran;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class NewRegistrationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $pendaftaran;

    public function __construct(Pendaftaran $pendaftaran)
    {
        $this->pendaftaran = $pendaftaran;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'new_registration',
            'title' => 'Pendaftaran Baru',
            'message' => "Pendaftaran baru dari {$this->pendaftaran->nama_siswa} - {$this->pendaftaran->no_pendaftaran}",
            'pendaftaran_id' => $this->pendaftaran->id,
            'no_pendaftaran' => $this->pendaftaran->no_pendaftaran,
            'nama_siswa' => $this->pendaftaran->nama_siswa,
            'program' => $this->pendaftaran->program_name,
            'action_url' => route('kepsek.pendaftaran.show', $this->pendaftaran->id),
            'icon' => 'fas fa-user-plus',
            'icon_color' => 'text-primary',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
