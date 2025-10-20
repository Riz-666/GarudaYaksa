<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class NewUserRegistrationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toArray($notifiable)
    {
        $roleLabels = [
            'ortu' => 'Orang Tua',
            'guru' => 'Guru',
            'kepsek' => 'Kepala Sekolah',
        ];

        return [
            'type' => 'new_user_registration',
            'title' => 'User Baru Mendaftar',
            'message' => "User baru {$this->user->nama} mendaftar sebagai {$roleLabels[$this->user->role]}",
            'user_id' => $this->user->id,
            'nama' => $this->user->nama,
            'email' => $this->user->email,
            'role' => $this->user->role,
            'action_url' => route('kepsek.users.index'),
            'icon' => 'fas fa-user-check',
            'icon_color' => 'text-success',
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toArray($notifiable));
    }
}
