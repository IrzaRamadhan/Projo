<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AssetDecommissionService
{
    /**
     * Mengajukan penghentian aset (decommission)
     * Asset harus dalam status aktif
     * Setelah diajukan, status_penghentian menjadi 'diusulkan'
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
            
            // Validasi: hanya asset aktif yang bisa diajukan decommission
            if ($asset->status !== 'aktif') {
                throw new \Exception('Hanya asset dengan status aktif yang dapat diajukan decommission.');
            }
            
            // Update asset dengan data penghentian
            $asset->update([
                'pengusul_penghentian_id' => $user->id,
                'tanggal_usulan_penghentian' => now(),
                'alasan_penghentian' => $reason,
                'status_penghentian' => 'diusulkan', // Menunggu verifikasi
            ]);
            
            // Log aktivitas
            UserActivityService::logProposeDecommission($asset, $user, $reason);
            
            // Kirim notifikasi ke verifikator
            AssetNotificationService::notifyDecommissionProposed($asset, $user, $reason);
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => 'Pengajuan decommission berhasil. Menunggu verifikasi.',
                'asset' => $asset->fresh(),
                'requires_verification' => true,
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'message' => 'Gagal mengajukan decommission: ' . $e->getMessage(),
            ];
        }
    }
    
    /**
     * Verifikasi penghentian aset (decommission) oleh Verifikator/Admin
     * Jika disetujui, status asset berubah menjadi 'non-aktif'
     * Jika ditolak, status tetap 'aktif' dan pengajuan decommission dibatalkan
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
            
            // Validasi: hanya bisa verifikasi jika status_penghentian = 'diusulkan'
            if ($asset->status_penghentian !== 'diusulkan') {
                throw new \Exception('Asset tidak dalam status pengajuan decommission.');
            }
            
            if ($approved) {
                // Jika disetujui, ubah status asset menjadi non-aktif
                $asset->update([
                    'status' => 'non-aktif',
                    'fase_siklus_hidup' => 'penghentian',
                    'status_penghentian' => 'disetujui',
                    'verifikator_penghentian_id' => $verifier->id,
                    'tanggal_verifikasi_penghentian' => now(),
                    'catatan_verifikasi_penghentian' => $note,
                ]);
            } else {
                // Jika ditolak, kembalikan ke aktif dan batalkan pengajuan
                $asset->update([
                    'status' => 'aktif', // Kembali ke aktif
                    'fase_siklus_hidup' => 'operasional',
                    'status_penghentian' => 'ditolak',
                    'verifikator_penghentian_id' => $verifier->id,
                    'tanggal_verifikasi_penghentian' => now(),
                    'catatan_verifikasi_penghentian' => $note,
                    // Reset data pengajuan
                    'pengusul_penghentian_id' => null,
                    'tanggal_usulan_penghentian' => null,
                    'alasan_penghentian' => null,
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
                    ? 'Decommission disetujui. Asset sekarang berstatus non-aktif.'
                    : 'Decommission ditolak. Asset kembali ke status aktif.',
                'asset' => $asset->fresh(),
                'approved' => $approved,
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'message' => 'Gagal memverifikasi decommission: ' . $e->getMessage(),
            ];
        }
    }
}
