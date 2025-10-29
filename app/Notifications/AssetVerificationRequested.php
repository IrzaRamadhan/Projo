<?php

namespace App\Notifications;

use App\Models\Asset;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AssetVerificationRequested extends Notification
{
    use Queueable;

    protected $asset;
    protected $actionType;

    /**
     * Create a new notification instance.
     */
    public function __construct(Asset $asset, string $actionType = 'asset_baru')
    {
        $this->asset = $asset;
        $this->actionType = $actionType;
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
        
        $actionText = $this->actionType === 'asset_baru' 
            ? 'Asset Baru Memerlukan Verifikasi' 
            : 'Permintaan Penghapusan Asset';

        return (new MailMessage)
            ->subject($actionText . ' - ' . config('app.name'))
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line($actionText)
            ->line('**Detail Asset:**')
            ->line('Nama Asset: ' . $this->asset->nama_aset)
            ->line('Kode BMD: ' . ($this->asset->kode_bmd ?? '-'))
            ->line('Kategori: ' . strtoupper($this->asset->kategori))
            ->line('Nilai Perolehan: Rp ' . number_format($this->asset->nilai_perolehan, 0, ',', '.'))
            ->line('Dinas: ' . ($this->asset->dinas?->name ?? '-'))
            ->line('Tanggal Dibuat: ' . $this->asset->created_at->format('d M Y, H:i:s'))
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
        $title = $this->actionType === 'asset_baru' 
            ? 'Asset Baru Memerlukan Verifikasi' 
            : 'Permintaan Penghapusan Asset';
            
        $message = "Asset {$this->asset->nama_aset} dari {$this->asset->dinas?->name} memerlukan verifikasi Anda";
        
        return [
            'type' => 'asset_verification_requested',
            'title' => $title,
            'message' => $message,
            'asset_id' => $this->asset->id,
            'asset_name' => $this->asset->nama_aset,
            'kode_bmd' => $this->asset->kode_bmd,
            'action_type' => $this->actionType,
            'dinas_name' => $this->asset->dinas?->name,
            'nilai_perolehan' => $this->asset->nilai_perolehan,
            'created_at' => $this->asset->created_at->toDateTimeString(),
            'link' => route('assets.show', $this->asset->id),
            'requires_action' => true,
        ];
    }
}
