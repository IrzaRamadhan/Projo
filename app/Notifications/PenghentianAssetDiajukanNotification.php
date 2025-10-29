<?php

namespace App\Notifications;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PenghentianAssetDiajukanNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $asset;
    protected $proposer;
    protected $reason;

    /**
     * Create a new notification instance.
     */
    public function __construct(Asset $asset, User $proposer, string $reason)
    {
        $this->asset = $asset;
        $this->proposer = $proposer;
        $this->reason = $reason;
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
        return (new MailMessage)
            ->subject('Pengajuan Penghentian Aset - Memerlukan Verifikasi')
            ->greeting("Halo {$notifiable->name},")
            ->line("Ada pengajuan penghentian aset yang memerlukan verifikasi Anda.")
            ->line("**Pengusul:** {$this->proposer->name}")
            ->line("**Aset:** {$this->asset->nama_aset}")
            ->line("**Kode BMD:** {$this->asset->kode_bmd}")
            ->line("**Alasan:** {$this->reason}")
            ->action('Lihat Detail Aset', route('assets.show', $this->asset->id))
            ->line('Silakan lakukan verifikasi sesegera mungkin.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'penghentian_asset_diajukan',
            'title' => 'Pengajuan Penghentian Aset',
            'message' => "{$this->proposer->name} mengajukan penghentian aset: {$this->asset->nama_aset}",
            'asset_id' => $this->asset->id,
            'asset_name' => $this->asset->nama_aset,
            'kode_bmd' => $this->asset->kode_bmd,
            'proposer_id' => $this->proposer->id,
            'proposer_name' => $this->proposer->name,
            'reason' => $this->reason,
            'link' => route('assets.show', $this->asset->id),
            'requires_action' => true,
        ];
    }
}
