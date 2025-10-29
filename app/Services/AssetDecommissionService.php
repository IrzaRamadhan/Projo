<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AssetDecommissionService
{
    /**
     * Mengajukan penghentian aset
     * 
     * @param Asset $asset
     * @param string $reason
     * @return array
     */
    public static function proposeDecommission(Asset $asset, string $reason): array
    {
        DB::beginTransaction();
        
        try {
            $user = Auth::user();
            $isDiskominfo = $user->dinas && strtolower($user->dinas->nama) === 'diskominfo';
            
            // Update asset dengan data penghentian
            $asset->update([
                'fase_siklus_hidup' => 'penghentian',
                'pengusul_penghentian_id' => $user->id,
                'tanggal_usulan_penghentian' => now(),
                'alasan_penghentian' => $reason,
                'status_penghentian' => $isDiskominfo ? 'otomatis_diverifikasi' : 'diusulkan',
            ]);
            
            // Jika Diskominfo, langsung set verifikasi
            if ($isDiskominfo) {
                $asset->update([
                    'verifikator_penghentian_id' => $user->id,
                    'tanggal_verifikasi_penghentian' => now(),
                    'catatan_verifikasi_penghentian' => 'Otomatis diverifikasi (Diskominfo)',
                ]);
            }
            
            // Log aktivitas
            UserActivityService::logProposeDecommission($asset, $user, $reason);
            
            // Kirim notifikasi hanya jika bukan Diskominfo (perlu verifikasi)
            if (!$isDiskominfo) {
                AssetNotificationService::notifyDecommissionProposed($asset, $user, $reason);
            }
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => $isDiskominfo 
                    ? 'Penghentian aset berhasil dilakukan dan otomatis terverifikasi'
                    : 'Pengajuan penghentian aset berhasil. Menunggu verifikasi.',
                'asset' => $asset->fresh(),
                'requires_verification' => !$isDiskominfo,
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'message' => 'Gagal mengajukan penghentian aset: ' . $e->getMessage(),
            ];
        }
    }
    
    /**
     * Verifikasi penghentian aset (oleh Verifikator/Admin)
     * 
     * @param Asset $asset
     * @param bool $approved
     * @param string|null $note
     * @return array
     */
    public static function verifyDecommission(Asset $asset, bool $approved, ?string $note = null): array
    {
        DB::beginTransaction();
        
        try {
            $verifier = Auth::user();
            
            // Update status verifikasi
            $asset->update([
                'status_penghentian' => $approved ? 'diverifikasi' : 'ditolak',
                'verifikator_penghentian_id' => $verifier->id,
                'tanggal_verifikasi_penghentian' => now(),
                'catatan_verifikasi_penghentian' => $note,
            ]);
            
            // Jika ditolak, kembalikan fase ke operasional
            if (!$approved) {
                $asset->update([
                    'fase_siklus_hidup' => 'operasional',
                ]);
            }
            
            // Log aktivitas
            UserActivityService::logVerifyDecommission($asset, $verifier, $approved, $note);
            
            // Kirim notifikasi ke pengusul
            AssetNotificationService::notifyDecommissionVerified($asset, $verifier, $approved, $note);
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => $approved 
                    ? 'Penghentian aset berhasil diverifikasi'
                    : 'Penghentian aset ditolak',
                'asset' => $asset->fresh(),
                'approved' => $approved,
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'message' => 'Gagal memverifikasi penghentian aset: ' . $e->getMessage(),
            ];
        }
    }
}
