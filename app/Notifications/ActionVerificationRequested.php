<?php

namespace App\Notifications;

use App\Models\UserLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ActionVerificationRequested extends Notification implements ShouldQueue
{
    use Queueable;

    protected $log;

    /**
     * Create a new notification instance.
     */
    public function __construct(UserLog $log)
    {
        $this->log = $log;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('user-logs.show', $this->log->id);

        return (new MailMessage)
            ->subject('Permintaan Verifikasi Aksi - ' . config('app.name'))
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Sebuah aksi memerlukan verifikasi Anda.')
            ->line('**Detail Aksi:**')
            ->line('User: ' . ($this->log->user?->name ?? 'N/A'))
            ->line('Aksi: ' . strtoupper($this->log->action_type))
            ->line('Deskripsi: ' . $this->log->description)
            ->line('Waktu: ' . $this->log->created_at->format('d M Y, H:i:s'))
            ->action('Lihat Detail & Verifikasi', $url)
            ->line('Silakan review dan lakukan approval atau rejection.')
            ->salutation('Terima kasih, ' . config('app.name'));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'log_id' => $this->log->id,
            'user_name' => $this->log->user?->name,
            'action_type' => $this->log->action_type,
            'description' => $this->log->description,
            'created_at' => $this->log->created_at->toDateTimeString(),
            'url' => route('user-logs.show', $this->log->id),
        ];
    }
}
