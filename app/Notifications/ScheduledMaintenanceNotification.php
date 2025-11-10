<?php

namespace App\Notifications;

use App\Models\Asset;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ScheduledMaintenanceNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $asset;

    /**
     * Create a new notification instance.
     */
    public function __construct(Asset $asset)
    {
        $this->asset = $asset;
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
        $assetName = $this->asset->nama_asset;
        $maintenanceDate = $this->asset->tanggal_pemeliharaan->format('d F Y');
        $dinas = $this->asset->dinas->nama ?? 'N/A';

        return (new MailMessage)
            ->subject('Reminder: Pemeliharaan Terjadwal Asset')
            ->greeting('Halo, ' . $notifiable->name)
            ->line("Asset **{$assetName}** dari {$dinas} memerlukan pemeliharaan terjadwal.")
            ->line("Tanggal pemeliharaan: **{$maintenanceDate}**")
            ->line('Mohon segera melakukan pemeliharaan asset ini.')
            ->action('Lihat Detail Asset', url("/assets/{$this->asset->id}"))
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
            'type' => 'scheduled_maintenance',
            'asset_id' => $this->asset->id,
            'asset_name' => $this->asset->nama_asset,
            'dinas_id' => $this->asset->dinas_id,
            'dinas_name' => $this->asset->dinas->nama ?? 'N/A',
            'maintenance_date' => $this->asset->tanggal_pemeliharaan,
            'periode' => $this->asset->periode_pemeliharaan . ' bulan',
            'message' => "Asset {$this->asset->nama_asset} memerlukan pemeliharaan terjadwal",
            'url' => url("/assets/{$this->asset->id}"),
        ];
    }
}
