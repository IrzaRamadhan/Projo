<?php

namespace App\Notifications;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PembuanganAssetDiverifikasiNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $asset;
    protected $verifier;
    protected $approved;
    protected $note;

    /**
     * Create a new notification instance.
     */
    public function __construct(Asset $asset, User $verifier, bool $approved, ?string $note = null)
    {
        $this->asset = $asset;
        $this->verifier = $verifier;
        $this->approved = $approved;
        $this->note = $note;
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
        $status = $this->approved ? 'Disetujui' : 'Ditolak';
        
        $mail = (new MailMessage)
            ->subject("Pengajuan Pembuangan Aset {$status}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Pengajuan pembuangan aset Anda telah {$status}.")
            ->line("**Verifikator:** {$this->verifier->name}")
            ->line("**Aset:** {$this->asset->nama_aset}")
            ->line("**Kode BMD:** {$this->asset->kode_bmd}")
            ->line("**Metode:** " . ucfirst($this->asset->metode_pembuangan))
            ->line("**Status:** " . ($this->approved ? 'Disetujui ✓' : 'Ditolak ✗'));

        if ($this->note) {
            $mail->line("**Catatan:** {$this->note}");
        }

        return $mail
            ->action('Lihat Detail Aset', route('assets.show', $this->asset->id))
            ->line('Terima kasih.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $status = $this->approved ? 'disetujui' : 'ditolak';
        
        return [
            'type' => 'pembuangan_asset_diverifikasi',
            'title' => 'Verifikasi Pembuangan Aset',
            'message' => "Pengajuan pembuangan aset {$this->asset->nama_aset} telah {$status} oleh {$this->verifier->name}",
            'asset_id' => $this->asset->id,
            'asset_name' => $this->asset->nama_aset,
            'kode_bmd' => $this->asset->kode_bmd,
            'verifier_id' => $this->verifier->id,
            'verifier_name' => $this->verifier->name,
            'approved' => $this->approved,
            'status' => $status,
            'method' => $this->asset->metode_pembuangan,
            'note' => $this->note,
            'link' => route('assets.show', $this->asset->id),
            'requires_action' => false,
        ];
    }
}
