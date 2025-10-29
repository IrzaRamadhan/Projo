<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AssetDisposalService
{
    /**
     * Mengajukan pembuangan aset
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
            $isDiskominfo = $user->dinas && strtolower($user->dinas->nama) === 'diskominfo';
            
            // Validasi: hanya bisa disposal jika sudah decommission dan terverifikasi
            if ($asset->fase_siklus_hidup !== 'penghentian') {
                return [
                    'success' => false,
                    'message' => 'Aset harus dalam fase penghentian terlebih dahulu',
                ];
            }
            
            if (!in_array($asset->status_penghentian, ['diverifikasi', 'otomatis_diverifikasi'])) {
                return [
                    'success' => false,
                    'message' => 'Penghentian aset harus diverifikasi terlebih dahulu',
                ];
            }
            
            // Update asset dengan data pembuangan
            $asset->update([
                'fase_siklus_hidup' => 'penghentian', // Masih penghentian sampai disposal diverifikasi
                'pengusul_pembuangan_id' => $user->id,
                'tanggal_usulan_pembuangan' => now(),
                'alasan_pembuangan' => $reason,
                'metode_pembuangan' => $method,
                'status_pembuangan' => $isDiskominfo ? 'otomatis_diverifikasi' : 'diusulkan',
            ]);
            
            // Jika Diskominfo, langsung set verifikasi dan ubah fase ke dibuang
            if ($isDiskominfo) {
                $asset->update([
                    'verifikator_pembuangan_id' => $user->id,
                    'tanggal_verifikasi_pembuangan' => now(),
                    'catatan_verifikasi_pembuangan' => 'Otomatis diverifikasi (Diskominfo)',
                    'fase_siklus_hidup' => 'dibuang',
                    'tanggal_pembuangan' => now(),
                ]);
            }
            
            // Log aktivitas
            UserActivityService::logProposeDisposal($asset, $user, $reason, $method);
            
            // Kirim notifikasi hanya jika bukan Diskominfo (perlu verifikasi)
            if (!$isDiskominfo) {
                AssetNotificationService::notifyDisposalProposed($asset, $user, $reason, $method);
            }
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => $isDiskominfo 
                    ? 'Pembuangan aset berhasil dilakukan dan otomatis terverifikasi'
                    : 'Pengajuan pembuangan aset berhasil. Menunggu verifikasi.',
                'asset' => $asset->fresh(),
                'requires_verification' => !$isDiskominfo,
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'message' => 'Gagal mengajukan pembuangan aset: ' . $e->getMessage(),
            ];
        }
    }
    
    /**
     * Verifikasi pembuangan aset (oleh Verifikator/Admin)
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
            
            // Update status verifikasi
            $updateData = [
                'status_pembuangan' => $approved ? 'diverifikasi' : 'ditolak',
                'verifikator_pembuangan_id' => $verifier->id,
                'tanggal_verifikasi_pembuangan' => now(),
                'catatan_verifikasi_pembuangan' => $note,
            ];
            
            // Jika disetujui, ubah fase ke dibuang
            if ($approved) {
                $updateData['fase_siklus_hidup'] = 'dibuang';
                $updateData['tanggal_pembuangan'] = now();
            }
            
            $asset->update($updateData);
            
            // Log aktivitas
            UserActivityService::logVerifyDisposal($asset, $verifier, $approved, $note);
            
            // Kirim notifikasi ke pengusul
            AssetNotificationService::notifyDisposalVerified($asset, $verifier, $approved, $note);
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => $approved 
                    ? 'Pembuangan aset berhasil diverifikasi'
                    : 'Pembuangan aset ditolak',
                'asset' => $asset->fresh(),
                'approved' => $approved,
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'message' => 'Gagal memverifikasi pembuangan aset: ' . $e->getMessage(),
            ];
        }
    }
}
