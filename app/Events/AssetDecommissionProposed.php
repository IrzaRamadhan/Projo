<?php

namespace App\Events;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AssetDecommissionProposed
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Asset $asset;
    public User $proposer;
    public string $reason;
    public bool $isUseable;

    /**
     * Create a new event instance.
     */
    public function __construct(Asset $asset, User $proposer, string $reason, bool $isUseable)
    {
        $this->asset = $asset;
        $this->proposer = $proposer;
        $this->reason = $reason;
        $this->isUseable = $isUseable;
    }
}
