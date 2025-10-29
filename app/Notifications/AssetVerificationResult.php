<?php

namespace App\Notifications;

use App\Models\Asset;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AssetVerificationResult extends Notification
{
    use Queueable;

    protected $asset;
    protected $status;
    protected $verifikator;

    /**
     * Create a new notification instance.
     */
    public function __construct(Asset $asset, string $status)
    {
        $this->asset = $asset;
        $this->status = $status; // 'disetujui' atau 'ditolak'
        $this->verifikator = $asset->verifikator;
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
        $url = route('assets.show', $this->asset->id);
        
        $isApproved = $this->status === 'disetujui';
        $subject = $isApproved ? 'Asset Disetujui' : 'Asset Ditolak';
        $color = $isApproved ? 'success' : 'error';

        $mail = (new MailMessage)
            ->subject($subject . ' - ' . config('app.name'))
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Asset Anda telah **' . ($isApproved ? 'disetujui' : 'ditolak') . '** oleh Verifikator.')
            ->line('**Detail Asset:**')
            ->line('Nama Asset: ' . $this->asset->nama_aset)
            ->line('Kode BMD: ' . ($this->asset->kode_bmd ?? '-'))
            ->line('Kategori: ' . strtoupper($this->asset->kategori))
            ->line('Verifikator: ' . ($this->verifikator?->name ?? '-'))
            ->line('Tanggal Verifikasi: ' . $this->asset->tanggal_verifikasi?->format('d M Y, H:i:s'));

        if (!$isApproved && $this->asset->catatan_verifikasi) {
            $mail->line('**Catatan Penolakan:**')
                ->line($this->asset->catatan_verifikasi);
        }

        $mail->action('Lihat Detail Asset', $url)
            ->salutation('Terima kasih, ' . config('app.name'));

        return $mail;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $isApproved = $this->status === 'disetujui';
        $title = $isApproved ? 'Asset Disetujui' : 'Asset Ditolak';
        $message = "Asset {$this->asset->nama_aset} telah " . ($isApproved ? 'disetujui' : 'ditolak') . " oleh {$this->verifikator?->name}";
        
        return [
            'type' => 'asset_verification_result',
            'title' => $title,
            'message' => $message,
            'asset_id' => $this->asset->id,
            'asset_name' => $this->asset->nama_aset,
            'kode_bmd' => $this->asset->kode_bmd,
            'status' => $this->status,
            'verifikator_name' => $this->verifikator?->name,
            'tanggal_verifikasi' => $this->asset->tanggal_verifikasi?->toDateTimeString(),
            'catatan_verifikasi' => $this->asset->catatan_verifikasi,
            'link' => route('assets.show', $this->asset->id),
            'requires_action' => false,
        ];
    }
}
