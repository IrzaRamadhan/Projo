<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\User;
use App\Models\Role;
use App\Notifications\PenghentianAssetDiajukanNotification;
use App\Notifications\PenghentianAssetDiverifikasiNotification;
use App\Notifications\PembuanganAssetDiajukanNotification;
use App\Notifications\PembuanganAssetDiverifikasiNotification;
use Illuminate\Support\Facades\Notification;

class AssetNotificationService
{
    /**
     * Kirim notifikasi ketika OPD mengajukan penghentian aset
     * Notifikasi dikirim ke Verifikator dan Admin
     */
    public static function notifyDecommissionProposed(Asset $asset, User $proposer, string $reason)
    {
        // Ambil semua Verifikator dan Admin
        $recipients = self::getVerifiersAndAdmins();
        
        if (count($recipients) > 0) {
            Notification::send(
                $recipients, 
                new PenghentianAssetDiajukanNotification($asset, $proposer, $reason)
            );
        }
    }

    /**
     * Kirim notifikasi ketika Verifikator/Admin memverifikasi penghentian aset
     * Notifikasi dikirim ke pengusul (OPD yang mengajukan)
     */
    public static function notifyDecommissionVerified(Asset $asset, User $verifier, bool $approved, ?string $note = null)
    {
        // Kirim notifikasi ke pengusul
        if ($asset->pengusulPenghentian) {
            $asset->pengusulPenghentian->notify(
                new PenghentianAssetDiverifikasiNotification($asset, $verifier, $approved, $note)
            );
        }
    }

    /**
     * Kirim notifikasi ketika OPD mengajukan pembuangan aset
     * Notifikasi dikirim ke Verifikator dan Admin
     */
    public static function notifyDisposalProposed(Asset $asset, User $proposer, string $reason, string $method)
    {
        // Ambil semua Verifikator dan Admin
        $recipients = self::getVerifiersAndAdmins();
        
        if (count($recipients) > 0) {
            Notification::send(
                $recipients, 
                new PembuanganAssetDiajukanNotification($asset, $proposer, $reason, $method)
            );
        }
    }

    /**
     * Kirim notifikasi ketika Verifikator/Admin memverifikasi pembuangan aset
     * Notifikasi dikirim ke pengusul (OPD yang mengajukan)
     */
    public static function notifyDisposalVerified(Asset $asset, User $verifier, bool $approved, ?string $note = null)
    {
        // Kirim notifikasi ke pengusul
        if ($asset->pengusulPembuangan) {
            $asset->pengusulPembuangan->notify(
                new PembuanganAssetDiverifikasiNotification($asset, $verifier, $approved, $note)
            );
        }
    }

    /**
     * Get users yang perlu menerima notifikasi (Verifikator + Admin)
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    protected static function getVerifiersAndAdmins()
    {
        // Cari role verifikator dan admin
        $roleNames = ['Verifikator', 'Admin', 'Diskominfo'];
        
        $roles = Role::whereIn('nama', $roleNames)->get();
        $roleIds = $roles->pluck('id')->toArray();
        
        return User::whereIn('role_id', $roleIds)->get();
    }
}
