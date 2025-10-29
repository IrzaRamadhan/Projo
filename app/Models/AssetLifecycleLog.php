<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetLifecycleLog extends Model
{
    protected $fillable = [
        'asset_id',
        'user_id',
        'action',
        'from_phase',
        'to_phase',
        'notes',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get formatted action text
     */
    public function getActionTextAttribute(): string
    {
        $actions = [
            'operation_start' => 'Asset dimulai untuk operasi',
            'maintenance_start' => 'Maintenance dimulai',
            'maintenance_complete' => 'Maintenance selesai',
            'decommission_proposed' => 'Decommission diajukan',
            'decommission_verified' => 'Decommission diverifikasi',
            'decommission_rejected' => 'Decommission ditolak',
            'disposal_proposed' => 'Disposal diajukan',
            'disposal_verified' => 'Disposal diverifikasi',
            'disposal_rejected' => 'Disposal ditolak',
            'disposal_completed' => 'Asset telah di-dispose',
            'reactivated' => 'Asset diaktifkan kembali',
            'data_updated' => 'Data asset diupdate',
        ];

        return $actions[$this->action] ?? $this->action;
    }
}
