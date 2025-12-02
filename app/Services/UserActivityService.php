<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserLog;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class UserActivityService
{
    /**
     * Log aktivitas user
     * 
     * @param string $actionType - create, update, delete, verify, reject, propose, etc
     * @param string $targetType - login, asset, penghentian_asset, pembuangan_asset, user, dll
     * @param mixed $targetId - ID dari target (jika ada)
     * @param string $description - Deskripsi aktivitas
     * @param array $meta - Data tambahan
     * @param bool $requiresVerification - Apakah perlu verifikasi
     * @return UserLog
     */
    public static function log(
        string $actionType,
        string $targetType,
        $targetId = null,
        string $description = null,
        array $meta = [],
        bool $requiresVerification = false
    ): UserLog {
        return UserLog::create([
            'user_id' => Auth::id(),
            'action_type' => $actionType,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'description' => $description,
            'meta' => $meta,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'method' => Request::method(),
            'url' => Request::fullUrl(),
            'requires_verification' => $requiresVerification,
            'status' => $requiresVerification ? 'pending' : 'approved',
        ]);
    }

    /**
     * Log login activity
     */
    public static function logLogin(User $user): UserLog
    {
        return UserLog::create([
            'user_id' => $user->id, // Explicitly use user ID instead of Auth::id()
            'action_type' => 'create',
            'target_type' => 'login',
            'target_id' => $user->id,
            'description' => "{$user->name} melakukan login",
            'meta' => [],
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'method' => Request::method(),
            'url' => Request::fullUrl(),
            'requires_verification' => false,
            'status' => 'approved',
        ]);
    }

    /**
     * Log logout activity
     */
    public static function logLogout(User $user): UserLog
    {
        return self::log(
            'delete',
            'login',
            $user->id,
            "{$user->name} melakukan logout"
        );
    }

    /**
     * Log create asset activity
     */
    public static function logCreateAsset($asset, User $user): UserLog
    {
        return self::log(
            'create',
            'asset',
            $asset->id,
            "{$user->name} membuat aset baru: {$asset->nama_aset}",
            [
                'asset_id' => $asset->id,
                'asset_name' => $asset->nama_aset,
                'kode_bmd' => $asset->kode_bmd,
            ]
        );
    }

    /**
     * Log update asset activity
     */
    public static function logUpdateAsset($asset, User $user, array $changes = []): UserLog
    {
        return self::log(
            'update',
            'asset',
            $asset->id,
            "{$user->name} memperbarui aset: {$asset->nama_aset}",
            [
                'asset_id' => $asset->id,
                'asset_name' => $asset->nama_aset,
                'changes' => $changes,
            ]
        );
    }

    /**
     * Log delete asset activity
     */
    public static function logDeleteAsset($asset, User $user): UserLog
    {
        return self::log(
            'delete',
            'asset',
            $asset->id,
            "{$user->name} menghapus aset: {$asset->nama_aset}",
            [
                'asset_id' => $asset->id,
                'asset_name' => $asset->nama_aset,
            ]
        );
    }

    /**
     * Log pengajuan penghentian aset (decommission)
     */
    public static function logProposeDecommission($asset, User $user, string $reason): UserLog
    {
        $isDiskominfo = $user->dinas && strtolower($user->dinas->nama) === 'diskominfo';
        
        return self::log(
            'create',
            'penghentian_asset',
            $asset->id,
            $isDiskominfo 
                ? "{$user->name} (Diskominfo) melakukan penghentian aset: {$asset->nama_aset}"
                : "{$user->name} mengajukan penghentian aset: {$asset->nama_aset}",
            [
                'asset_id' => $asset->id,
                'asset_name' => $asset->nama_aset,
                'reason' => $reason,
                'is_diskominfo' => $isDiskominfo,
                'status' => $isDiskominfo ? 'otomatis_diverifikasi' : 'diusulkan',
            ],
            !$isDiskominfo // Hanya perlu verifikasi jika bukan Diskominfo
        );
    }

    /**
     * Log verifikasi penghentian aset
     */
    public static function logVerifyDecommission($asset, User $verifier, bool $approved, string $note = null): UserLog
    {
        $status = $approved ? 'diverifikasi' : 'ditolak';
        
        return self::log(
            $approved ? 'verify' : 'reject',
            'penghentian_asset',
            $asset->id,
            "{$verifier->name} " . ($approved ? 'menyetujui' : 'menolak') . " penghentian aset: {$asset->nama_aset}",
            [
                'asset_id' => $asset->id,
                'asset_name' => $asset->nama_aset,
                'status' => $status,
                'verification_note' => $note,
                'proposer_id' => $asset->pengusul_penghentian_id,
            ]
        );
    }

    /**
     * Log pengajuan pembuangan aset (disposal)
     */
    public static function logProposeDisposal($asset, User $user, string $reason, string $method): UserLog
    {
        $isDiskominfo = $user->dinas && strtolower($user->dinas->nama) === 'diskominfo';
        
        return self::log(
            'create',
            'pembuangan_asset',
            $asset->id,
            $isDiskominfo 
                ? "{$user->name} (Diskominfo) melakukan pembuangan aset: {$asset->nama_aset}"
                : "{$user->name} mengajukan pembuangan aset: {$asset->nama_aset}",
            [
                'asset_id' => $asset->id,
                'asset_name' => $asset->nama_aset,
                'reason' => $reason,
                'method' => $method,
                'is_diskominfo' => $isDiskominfo,
                'status' => $isDiskominfo ? 'otomatis_diverifikasi' : 'diusulkan',
            ],
            !$isDiskominfo // Hanya perlu verifikasi jika bukan Diskominfo
        );
    }

    /**
     * Log verifikasi pembuangan aset
     */
    public static function logVerifyDisposal($asset, User $verifier, bool $approved, string $note = null): UserLog
    {
        $status = $approved ? 'diverifikasi' : 'ditolak';
        
        return self::log(
            $approved ? 'verify' : 'reject',
            'pembuangan_asset',
            $asset->id,
            "{$verifier->name} " . ($approved ? 'menyetujui' : 'menolak') . " pembuangan aset: {$asset->nama_aset}",
            [
                'asset_id' => $asset->id,
                'asset_name' => $asset->nama_aset,
                'status' => $status,
                'verification_note' => $note,
                'method' => $asset->metode_pembuangan,
                'proposer_id' => $asset->pengusul_pembuangan_id,
            ]
        );
    }

    /**
     * Get users yang perlu menerima notifikasi (Verifikator + Admin)
     */
    public static function getVerifiersAndAdmins(): array
    {
        // Cari role verifikator dan admin
        $verifikatorRole = Role::where('nama', 'Verifikator')->first();
        $adminRole = Role::where('nama', 'Admin')->first();
        
        $userIds = [];
        
        if ($verifikatorRole) {
            $userIds = array_merge($userIds, User::where('role_id', $verifikatorRole->id)->pluck('id')->toArray());
        }
        
        if ($adminRole) {
            $userIds = array_merge($userIds, User::where('role_id', $adminRole->id)->pluck('id')->toArray());
        }
        
        // Hapus duplikat dan return users
        $userIds = array_unique($userIds);
        
        return User::whereIn('id', $userIds)->get()->toArray();
    }
}
