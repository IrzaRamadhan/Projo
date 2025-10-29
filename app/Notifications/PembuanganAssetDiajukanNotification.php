<?php

namespace App\Notifications;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PembuanganAssetDiajukanNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $asset;
    protected $proposer;
    protected $reason;
    protected $method;

    /**
     * Create a new notification instance.
     */
    public function __construct(Asset $asset, User $proposer, string $reason, string $method)
    {
        $this->asset = $asset;
        $this->proposer = $proposer;
        $this->reason = $reason;
        $this->method = $method;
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
            ->subject('Pengajuan Pembuangan Aset - Memerlukan Verifikasi')
            ->greeting("Halo {$notifiable->name},")
            ->line("Ada pengajuan pembuangan aset yang memerlukan verifikasi Anda.")
            ->line("**Pengusul:** {$this->proposer->name}")
            ->line("**Aset:** {$this->asset->nama_aset}")
            ->line("**Kode BMD:** {$this->asset->kode_bmd}")
            ->line("**Metode Pembuangan:** " . ucfirst($this->method))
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
            'type' => 'pembuangan_asset_diajukan',
            'title' => 'Pengajuan Pembuangan Aset',
            'message' => "{$this->proposer->name} mengajukan pembuangan aset: {$this->asset->nama_aset}",
            'asset_id' => $this->asset->id,
            'asset_name' => $this->asset->nama_aset,
            'kode_bmd' => $this->asset->kode_bmd,
            'proposer_id' => $this->proposer->id,
            'proposer_name' => $this->proposer->name,
            'reason' => $this->reason,
            'method' => $this->method,
            'link' => route('assets.show', $this->asset->id),
            'requires_action' => true,
        ];
    }
}
