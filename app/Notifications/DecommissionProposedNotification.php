<?php

namespace App\Notifications;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DecommissionProposedNotification extends Notification
{
    use Queueable;

    protected Asset $asset;
    protected User $proposer;
    protected string $reason;
    protected bool $isUseable;

    /**
     * Create a new notification instance.
     */
    public function __construct(Asset $asset, User $proposer, string $reason, bool $isUseable)
    {
        $this->asset = $asset;
        $this->proposer = $proposer;
        $this->reason = $reason;
        $this->isUseable = $isUseable;
    }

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
        $useableStatus = $this->isUseable ? 'masih dapat digunakan' : 'tidak dapat digunakan';
        
        return (new MailMessage)
            ->subject('Pengajuan Decommission Asset - ' . $this->asset->nama_aset)
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Terdapat pengajuan decommission asset yang memerlukan verifikasi Anda.')
            ->line('**Detail Asset:**')
            ->line('Nama Asset: ' . $this->asset->nama_aset)
            ->line('Kode BMD: ' . $this->asset->kode_bmd)
            ->line('Status: ' . $useableStatus)
            ->line('**Alasan:** ' . $this->reason)
            ->line('**Diajukan oleh:** ' . $this->proposer->name . ' (' . $this->proposer->dinas->nama . ')')
            ->action('Lihat Detail & Verifikasi', url('/assets/' . $this->asset->id))
            ->line('Terima kasih!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'decommission_proposed',
            'asset_id' => $this->asset->id,
            'asset_name' => $this->asset->nama_aset,
            'proposer_id' => $this->proposer->id,
            'proposer_name' => $this->proposer->name,
            'reason' => $this->reason,
            'is_useable' => $this->isUseable,
            'proposed_at' => now()->toDateTimeString(),
        ];
    }
}
