<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\User;
use App\Models\AssetLifecycleLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ScheduledMaintenanceNotification;
use Exception;

class MaintenanceService
{
    /**
     * Start maintenance untuk asset
     * Ketika parent maintenance, semua children juga ikut maintenance
     * 
     * @param Asset $asset
     * @param User $user
     * @param array $data Data maintenance (optional untuk start)
     * @param bool $isScheduled Apakah ini scheduled atau insidental
     * @return Asset
     * @throws Exception
     */
    public function startMaintenance(
        Asset $asset, 
        User $user, 
        array $data = [], 
        bool $isScheduled = false
    ): Asset {
        // Validasi: hanya asset aktif yang bisa maintenance
        if ($asset->status !== 'aktif') {
            throw new Exception('Hanya asset dengan status "aktif" yang dapat dimaintenance.');
        }

        DB::beginTransaction();
        try {
            // Update status asset ke pemeliharaan
            $updateData = [
                'status' => 'pemeliharaan',
                'fase_siklus_hidup' => 'pemeliharaan',
                'is_scheduled_maintenance' => $isScheduled,
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ];

            $asset->update($updateData);

            // Log lifecycle
            AssetLifecycleLog::create([
                'asset_id' => $asset->id,
                'user_id' => $user->id,
                'action' => 'maintenance_start',
                'from_phase' => 'aktif',
                'to_phase' => 'pemeliharaan',
                'notes' => $isScheduled ? 'Pemeliharaan terjadwal dimulai' : 'Pemeliharaan insidental dimulai',
                'metadata' => [
                    'is_scheduled' => $isScheduled,
                ],
            ]);

            // Jika asset punya children, semua children juga masuk maintenance
            if ($asset->hasChildren()) {
                $this->setChildrenToMaintenance($asset, $user, $isScheduled);
            }

            DB::commit();
            return $asset->fresh();
            
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Complete maintenance untuk asset
     * Update semua data pemeliharaan dan hitung next schedule
     * 
     * @param Asset $asset
     * @param User $user
     * @param array $data Data pemeliharaan (wajib untuk complete)
     * @return Asset
     * @throws Exception
     */
    public function completeMaintenance(Asset $asset, User $user, array $data): Asset
    {
        // Validasi: hanya asset dalam maintenance yang bisa complete
        if ($asset->status !== 'pemeliharaan') {
            throw new Exception('Hanya asset dengan status "pemeliharaan" yang dapat diselesaikan.');
        }

        DB::beginTransaction();
        try {
            // Prepare update data
            $updateData = [
                'status' => 'aktif',
                'fase_siklus_hidup' => 'operasional',
                'tanggal_pemeliharaan_selesai' => now(),
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ];

            // Update data dari form
            if (isset($data['harga_pemeliharaan'])) {
                $updateData['harga_pemeliharaan'] = $data['harga_pemeliharaan'];
            }
            if (isset($data['keterangan_pemeliharaan'])) {
                $updateData['keterangan_pemeliharaan'] = $data['keterangan_pemeliharaan'];
            }
            if (isset($data['bukti_pemeliharaan'])) {
                // Delete old file jika ada
                if ($asset->bukti_pemeliharaan) {
                    Storage::disk('public')->delete($asset->bukti_pemeliharaan);
                }
                // Upload new file
                $updateData['bukti_pemeliharaan'] = $this->handleFileUpload(
                    $data['bukti_pemeliharaan'], 
                    $asset
                );
            }

            // Hitung next scheduled maintenance berdasarkan periode
            if ($asset->periode_pemeliharaan) {
                $updateData['tanggal_pemeliharaan'] = now()->addMonths((int)$asset->periode_pemeliharaan);
                $updateData['notifikasi_pemeliharaan_terkirim'] = null; // Reset notifikasi
            }

            // Update semua field yang dapat diubah dari form
            // Sesuai requirement: "seluruh data sebelumnya dapat diupdate"
            $allowedFields = [
                'nama_asset', 'kode_bmd', 'nomor_seri', 'kategori',
                // 'lokasi_id', 'dinas_id', 'periode_pemeliharaan' // TODO: Field removed from migration
            ];
            foreach ($allowedFields as $field) {
                if (isset($data[$field]) && !empty($data[$field])) {
                    $updateData[$field] = $data[$field];
                }
            }

            $asset->update($updateData);

            // Log lifecycle
            AssetLifecycleLog::create([
                'asset_id' => $asset->id,
                'user_id' => $user->id,
                'action' => 'maintenance_complete',
                'from_phase' => 'pemeliharaan',
                'to_phase' => 'aktif',
                'notes' => $data['keterangan_pemeliharaan'] ?? 'Pemeliharaan selesai',
                'metadata' => [
                    'cost' => $data['harga_pemeliharaan'] ?? null,
                    'next_maintenance' => $updateData['tanggal_pemeliharaan'] ?? null,
                ],
            ]);

            // Jika asset punya children, children juga kembali aktif
            if ($asset->hasChildren()) {
                $this->setChildrenToActive($asset, $user);
            }

            DB::commit();
            return $asset->fresh();
            
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Set semua children ke status maintenance
     * 
     * @param Asset $parent
     * @param User $user
     * @param bool $isScheduled
     * @return void
     */
    private function setChildrenToMaintenance(Asset $parent, User $user, bool $isScheduled): void
    {
        $children = $parent->children()->where('status', 'aktif')->get();
        
        foreach ($children as $child) {
            $child->update([
                'status' => 'pemeliharaan',
                'fase_siklus_hidup' => 'pemeliharaan',
                'is_scheduled_maintenance' => $isScheduled,
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            // Log lifecycle untuk child
            AssetLifecycleLog::create([
                'asset_id' => $child->id,
                'user_id' => $user->id,
                'action' => 'maintenance_start',
                'from_phase' => 'aktif',
                'to_phase' => 'pemeliharaan',
                'notes' => "Ikut maintenance karena parent asset #{$parent->id} ({$parent->nama_asset}) sedang maintenance",
                'metadata' => [
                    'parent_id' => $parent->id,
                    'triggered_by_parent' => true,
                ],
            ]);

            // Recursive: jika child punya children, children-nya juga maintenance
            if ($child->hasChildren()) {
                $this->setChildrenToMaintenance($child, $user, $isScheduled);
            }
        }
    }

    /**
     * Set semua children kembali ke status aktif
     * 
     * @param Asset $parent
     * @param User $user
     * @return void
     */
    private function setChildrenToActive(Asset $parent, User $user): void
    {
        $children = $parent->children()->where('status', 'pemeliharaan')->get();
        
        foreach ($children as $child) {
            $child->update([
                'status' => 'aktif',
                'fase_siklus_hidup' => 'operasional',
                'tanggal_pemeliharaan_selesai' => now(),
                // 'updated_by' => $user->id, // TODO: Field removed from migration
            ]);

            // Hitung next maintenance untuk child
            if ($child->periode_pemeliharaan) {
                $child->update([
                    'tanggal_pemeliharaan' => now()->addMonths((int)$child->periode_pemeliharaan),
                ]);
            }

            // Log lifecycle untuk child
            AssetLifecycleLog::create([
                'asset_id' => $child->id,
                'user_id' => $user->id,
                'action' => 'maintenance_complete',
                'from_phase' => 'pemeliharaan',
                'to_phase' => 'aktif',
                'notes' => "Kembali aktif karena parent asset #{$parent->id} ({$parent->nama_asset}) selesai maintenance",
                'metadata' => [
                    'parent_id' => $parent->id,
                    'triggered_by_parent' => true,
                ],
            ]);

            // Recursive: jika child punya children, children-nya juga aktif
            if ($child->hasChildren()) {
                $this->setChildrenToActive($child, $user);
            }
        }
    }

    /**
     * Handle file upload untuk bukti pemeliharaan
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @param Asset $asset
     * @return string File path
     */
    private function handleFileUpload($file, Asset $asset): string
    {
        if (!$file || !$file->isValid()) {
            throw new Exception('File bukti pemeliharaan tidak valid.');
        }

        // Store file di storage/app/public/maintenance/{asset_id}/
        $path = $file->store("maintenance/{$asset->id}", 'public');
        
        return $path;
    }

    /**
     * Get assets yang perlu maintenance (scheduled)
     * Untuk di-trigger oleh command scheduler
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAssetsNeedingMaintenance()
    {
        return Asset::where('status', 'aktif')
            ->whereNotNull('tanggal_pemeliharaan')
            ->whereNotNull('periode_pemeliharaan')
            ->where('tanggal_pemeliharaan', '<=', now())
            ->whereNull('notifikasi_pemeliharaan_terkirim')
            ->get();
    }

    /**
     * Send scheduled maintenance notifications
     * Kirim ke OPD dinas terkait, Admin dinas terkait, dan Diskominfo
     * 
     * @param Asset $asset
     * @return void
     */
    public function sendMaintenanceNotification(Asset $asset): void
    {
        // Get recipients: OPD dinas, Admin Dinas, Diskominfo
        $recipients = User::whereHas('role', function ($query) {
                $query->whereIn('name', ['opd', 'admin dinas', 'diskominfo']);
            })
            ->where(function ($query) use ($asset) {
                // dinas_id field removed - filtering by unit_kerja_id or role instead
                $query->whereHas('role', function ($q) {
                    $q->where('nama', 'diskominfo'); // Semua diskominfo
                });
            })
            ->get();

        if ($recipients->count() > 0) {
            Notification::send($recipients, new ScheduledMaintenanceNotification($asset));
            
            // Update flag notifikasi terkirim
            $asset->update([
                'notifikasi_pemeliharaan_terkirim' => now(),
            ]);
        }
    }
}
