<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserBaruNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public User $user) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pengguna baru mendaftar')
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Pengguna baru telah mendaftar menggunakan Google.')
            ->line('Nama: '.$this->user->name)
            ->line('Email: '.$this->user->email)
            ->action('Lihat Dashboard', route('dashboard'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'user_id' => $this->user->id,
            'nama' => $this->user->name,
            'email' => $this->user->email,
            'pesan' => 'Pengguna baru mendaftar via Google: '.$this->user->name,
        ];
    }
}
