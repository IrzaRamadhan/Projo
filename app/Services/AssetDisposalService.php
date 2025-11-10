<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AssetDisposalService
{
    /**
     * Mengajukan pembuangan aset (disposal)
     * Asset harus dalam status non-aktif (setelah decommission disetujui)
     * 
     * @param Asset $asset
     * @param string $reason
     * @param string $method - dijual, dihibahkan, dimusnahkan, lainnya
     * @return array
     */
    public static function proposeDisposal(Asset $asset, string $reason, string $method): array
    {
        DB::beginTransaction();
        
        try {
            $user = Auth::user();
            
            // Validasi: hanya bisa disposal jika status non-aktif (setelah decommission disetujui)
            if ($asset->status !== 'non-aktif') {
                return [
                    'success' => false,
                    'message' => 'Hanya asset dengan status non-aktif yang dapat diajukan disposal.',
                ];
            }
            
            if ($asset->status_penghentian !== 'disetujui') {
                return [
                    'success' => false,
                    'message' => 'Decommission harus disetujui terlebih dahulu sebelum disposal.',
                ];
            }
            
            // Update asset dengan data pembuangan
            $asset->update([
                'pengusul_pembuangan_id' => $user->id,
                'tanggal_usulan_pembuangan' => now(),
                'alasan_pembuangan' => $reason,
                'metode_pembuangan' => $method,
                'status_pembuangan' => 'diusulkan', // Menunggu verifikasi
            ]);
            
            // Log aktivitas
            UserActivityService::logProposeDisposal($asset, $user, $reason, $method);
            
            // Kirim notifikasi ke verifikator
            AssetNotificationService::notifyDisposalProposed($asset, $user, $reason, $method);
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => 'Pengajuan disposal berhasil. Menunggu verifikasi.',
                'asset' => $asset->fresh(),
                'requires_verification' => true,
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'message' => 'Gagal mengajukan disposal: ' . $e->getMessage(),
            ];
        }
    }
    
    /**
     * Verifikasi pembuangan aset (disposal) oleh Verifikator/Admin
     * Jika disetujui, status asset berubah menjadi 'dihapus'
     * Jika ditolak, tetap di status non-aktif dan pengajuan disposal dibatalkan
     * 
     * @param Asset $asset
     * @param bool $approved
     * @param string|null $note
     * @return array
     */
    public static function verifyDisposal(Asset $asset, bool $approved, ?string $note = null): array
    {
        DB::beginTransaction();
        
        try {
            $verifier = Auth::user();
            
            // Validasi: hanya bisa verifikasi jika status_pembuangan = 'diusulkan'
            if ($asset->status_pembuangan !== 'diusulkan') {
                throw new \Exception('Asset tidak dalam status pengajuan disposal.');
            }
            
            if ($approved) {
                // Jika disetujui, ubah status asset menjadi dihapus
                $asset->update([
                    'status' => 'dihapus',
                    'fase_siklus_hidup' => 'dibuang',
                    'status_pembuangan' => 'disetujui',
                    'verifikator_pembuangan_id' => $verifier->id,
                    'tanggal_verifikasi_pembuangan' => now(),
                    'catatan_verifikasi_pembuangan' => $note,
                    'tanggal_pembuangan' => now(),
                ]);
            } else {
                // Jika ditolak, tetap non-aktif dan batalkan pengajuan disposal
                $asset->update([
                    'status_pembuangan' => 'ditolak',
                    'verifikator_pembuangan_id' => $verifier->id,
                    'tanggal_verifikasi_pembuangan' => now(),
                    'catatan_verifikasi_pembuangan' => $note,
                    // Reset data pengajuan disposal
                    'pengusul_pembuangan_id' => null,
                    'tanggal_usulan_pembuangan' => null,
                    'alasan_pembuangan' => null,
                    'metode_pembuangan' => null,
                ]);
            }
            
            // Log aktivitas
            UserActivityService::logVerifyDisposal($asset, $verifier, $approved, $note);
            
            // Kirim notifikasi ke pengusul
            AssetNotificationService::notifyDisposalVerified($asset, $verifier, $approved, $note);
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => $approved 
                    ? 'Disposal disetujui. Asset sekarang berstatus dihapus.'
                    : 'Disposal ditolak. Asset tetap dalam status non-aktif.',
                'asset' => $asset->fresh(),
                'approved' => $approved,
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'message' => 'Gagal memverifikasi disposal: ' . $e->getMessage(),
            ];
        }
    }
}
