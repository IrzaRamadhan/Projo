<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\AssetLifecycleLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Exception;

class AssetLifecycleService
{
    /**
     * Start maintenance for an asset
     */
    public function startMaintenance(Asset $asset, User $user, ?string $notes = null): Asset
    {
        if (!$asset->canMoveToMaintenance()) {
            throw new Exception('Asset tidak dapat dipindahkan ke maintenance dari phase saat ini');
        }

        DB::beginTransaction();
        try {
            $fromPhase = $asset->lifecycle_phase;
            
            $asset->update([
                'lifecycle_phase' => 'maintenance',
                'status' => 'maintenance',
            ]);

            $this->logAction($asset, $user, 'maintenance_start', $fromPhase, 'maintenance', $notes);

            DB::commit();
            return $asset->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Complete maintenance and return to operation
     */
    public function completeMaintenance(Asset $asset, User $user, ?string $notes = null): Asset
    {
        if (!$asset->isInMaintenance()) {
            throw new Exception('Asset tidak dalam status maintenance');
        }

        DB::beginTransaction();
        try {
            $asset->update([
                'lifecycle_phase' => 'operation',
                'status' => 'aktif',
                'tanggal_pemeliharaan' => now(),
            ]);

            $this->logAction($asset, $user, 'maintenance_complete', 'maintenance', 'operation', $notes);

            DB::commit();
            return $asset->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Propose asset for decommission
     */
    public function proposeDecommission(Asset $asset, User $proposer, string $reason, bool $isUseable): Asset
    {
        if (!$asset->canProposeDecommission()) {
            throw new Exception('Asset tidak dapat diajukan untuk decommission dari phase saat ini');
        }

        DB::beginTransaction();
        try {
            $asset->update([
                'is_useable' => $isUseable,
                'decommission_proposer_id' => $proposer->id,
                'decommission_proposed_at' => now(),
                'decommission_reason' => $reason,
                'decommission_status' => 'pending',
            ]);

            $this->logAction(
                $asset, 
                $proposer, 
                'decommission_proposed', 
                $asset->lifecycle_phase, 
                null,
                $reason,
                ['is_useable' => $isUseable]
            );

            // TODO: Send notification to verificator
            
            DB::commit();
            return $asset->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Verify decommission (by Verificator)
     */
    public function verifyDecommission(Asset $asset, User $verificator, bool $approved, ?string $notes = null): Asset
    {
        if ($asset->decommission_status !== 'pending') {
            throw new Exception('Asset tidak dalam status pending decommission');
        }

        DB::beginTransaction();
        try {
            if ($approved) {
                // If asset is not useable, move to decommission phase
                if (!$asset->is_useable) {
                    $asset->update([
                        'lifecycle_phase' => 'decommission',
                        'status' => 'nonaktif',
                        'decommission_status' => 'verified',
                    ]);
                    
                    $this->logAction(
                        $asset, 
                        $verificator, 
                        'decommission_verified', 
                        'operation', 
                        'decommission',
                        $notes
                    );
                } else {
                    // If still useable, keep in operation but mark as verified for potential future disposal
                    $asset->update([
                        'decommission_status' => 'verified',
                    ]);
                    
                    $this->logAction(
                        $asset, 
                        $verificator, 
                        'decommission_verified', 
                        null, 
                        null,
                        $notes . ' (Asset masih dapat digunakan)'
                    );
                }
            } else {
                // Reject decommission
                $asset->update([
                    'decommission_status' => 'rejected',
                    'decommission_proposer_id' => null,
                    'decommission_proposed_at' => null,
                    'decommission_reason' => null,
                ]);
                
                $this->logAction(
                    $asset, 
                    $verificator, 
                    'decommission_rejected', 
                    null, 
                    null,
                    $notes
                );
            }

            DB::commit();
            return $asset->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Propose asset for disposal
     */
    public function proposeDisposal(
        Asset $asset, 
        User $proposer, 
        string $reason, 
        string $method
    ): Asset {
        if (!$asset->canProposeDisposal()) {
            throw new Exception('Asset harus dalam status decommission dan terverifikasi sebelum dapat diajukan disposal');
        }

        DB::beginTransaction();
        try {
            $asset->update([
                'disposal_proposer_id' => $proposer->id,
                'disposal_proposed_at' => now(),
                'disposal_reason' => $reason,
                'disposal_method' => $method,
                'disposal_status' => 'pending',
            ]);

            $this->logAction(
                $asset, 
                $proposer, 
                'disposal_proposed', 
                null, 
                null,
                $reason,
                ['disposal_method' => $method]
            );

            // TODO: Send notification to verificator
            
            DB::commit();
            return $asset->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Verify disposal (by Verificator)
     */
    public function verifyDisposal(Asset $asset, User $verificator, bool $approved, ?string $notes = null): Asset
    {
        if ($asset->disposal_status !== 'pending') {
            throw new Exception('Asset tidak dalam status pending disposal');
        }

        DB::beginTransaction();
        try {
            if ($approved) {
                $asset->update([
                    'lifecycle_phase' => 'disposed',
                    'status' => 'nonaktif',
                    'disposal_status' => 'verified',
                ]);
                
                $this->logAction(
                    $asset, 
                    $verificator, 
                    'disposal_verified', 
                    'decommission', 
                    'disposed',
                    $notes
                );
            } else {
                // Reject disposal, stay in decommission but remain nonactive
                $asset->update([
                    'disposal_status' => 'rejected',
                    'disposal_proposer_id' => null,
                    'disposal_proposed_at' => null,
                    'disposal_reason' => null,
                    'disposal_method' => null,
                ]);
                
                $this->logAction(
                    $asset, 
                    $verificator, 
                    'disposal_rejected', 
                    null, 
                    null,
                    $notes
                );
            }

            DB::commit();
            return $asset->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Complete disposal process
     */
    public function completeDisposal(Asset $asset, User $user, ?string $notes = null): Asset
    {
        if ($asset->disposal_status !== 'verified') {
            throw new Exception('Disposal harus diverifikasi terlebih dahulu');
        }

        DB::beginTransaction();
        try {
            $asset->update([
                'disposal_status' => 'completed',
                'disposed_at' => now(),
            ]);

            $this->logAction(
                $asset, 
                $user, 
                'disposal_completed', 
                null, 
                null,
                $notes
            );

            DB::commit();
            return $asset->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Reactivate asset (bring back to operation from decommission)
     */
    public function reactivateAsset(Asset $asset, User $user, ?string $notes = null): Asset
    {
        if (!$asset->isDecommissioned()) {
            throw new Exception('Hanya asset yang decommissioned yang dapat direaktivasi');
        }

        DB::beginTransaction();
        try {
            $asset->update([
                'lifecycle_phase' => 'operation',
                'status' => 'aktif',
                'is_useable' => true,
                'decommission_status' => null,
                'decommission_proposer_id' => null,
                'decommission_proposed_at' => null,
                'decommission_reason' => null,
            ]);

            $this->logAction(
                $asset, 
                $user, 
                'reactivated', 
                'decommission', 
                'operation',
                $notes
            );

            DB::commit();
            return $asset->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update asset data (during operation)
     */
    public function updateAssetData(Asset $asset, User $user, array $data, ?string $notes = null): Asset
    {
        DB::beginTransaction();
        try {
            $asset->update($data);

            $this->logAction(
                $asset, 
                $user, 
                'data_updated', 
                null, 
                null,
                $notes,
                ['updated_fields' => array_keys($data)]
            );

            DB::commit();
            return $asset->fresh();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Log lifecycle action
     */
    protected function logAction(
        Asset $asset,
        User $user,
        string $action,
        ?string $fromPhase = null,
        ?string $toPhase = null,
        ?string $notes = null,
        ?array $metadata = null
    ): AssetLifecycleLog {
        return AssetLifecycleLog::create([
            'asset_id' => $asset->id,
            'user_id' => $user->id,
            'action' => $action,
            'from_phase' => $fromPhase,
            'to_phase' => $toPhase,
            'notes' => $notes,
            'metadata' => $metadata,
        ]);
    }

    /**
     * Get lifecycle history for an asset
     */
    public function getLifecycleHistory(Asset $asset)
    {
        return AssetLifecycleLog::where('asset_id', $asset->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
