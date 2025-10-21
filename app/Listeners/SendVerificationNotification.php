<?php

namespace App\Listeners;

use App\Events\ActionLogged;
use App\Models\User;
use App\Notifications\ActionVerificationRequested;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendVerificationNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ActionLogged $event): void
    {
        $log = $event->log;

        // Only send notification if verification is required
        if (!$log->requires_verification) {
            return;
        }

        // Get approvers (users with role_id 1 or 2 - admin/supervisor)
        // Adjust this based on your role system
        $approvers = User::whereIn('role_id', [1, 2])
            ->where('id', '!=', $log->user_id) // Don't notify the user who performed the action
            ->get();

        if ($approvers->isNotEmpty()) {
            Notification::send($approvers, new ActionVerificationRequested($log));
        }
    }
}
