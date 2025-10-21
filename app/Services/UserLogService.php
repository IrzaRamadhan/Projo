<?php

namespace App\Services;

use App\Events\ActionLogged;
use App\Events\ActionVerified;
use App\Models\UserLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserLogService
{
    /**
     * Create a user log entry
     *
     * @param string $actionType
     * @param string|null $description
     * @param array $options
     * @return UserLog
     */
    public function log(
        string $actionType,
        ?string $description = null,
        array $options = []
    ): UserLog {
        $request = request();

        $requiresVerification = $options['requires_verification'] ?? false;

        $log = UserLog::create([
            'user_id' => $options['user_id'] ?? Auth::id(),
            'action_type' => $actionType,
            'target_type' => $options['target_type'] ?? null,
            'target_id' => $options['target_id'] ?? null,
            'description' => $description ?? $this->generateDescription($actionType, $options),
            'meta' => $options['meta'] ?? null,
            'ip_address' => $request ? $request->ip() : null,
            'user_agent' => $request ? $request->userAgent() : null,
            'method' => $request ? $request->method() : null,
            'url' => $request ? $request->fullUrl() : null,
            'requires_verification' => $requiresVerification,
            'status' => $requiresVerification ? 'pending' : 'approved',
        ]);

        // Trigger event if verification is required
        if ($log->requires_verification) {
            event(new ActionLogged($log));
        }

        return $log;
    }

    /**
     * Log with verification required
     *
     * @param string $actionType
     * @param string|null $description
     * @param array $options
     * @return UserLog
     */
    public function logWithVerification(
        string $actionType,
        ?string $description = null,
        array $options = []
    ): UserLog {
        $options['requires_verification'] = true;
        return $this->log($actionType, $description, $options);
    }

    /**
     * Log create action
     *
     * @param object $model
     * @param string|null $description
     * @param array $meta
     * @return UserLog
     */
    public function logCreate($model, ?string $description = null, array $meta = []): UserLog
    {
        return $this->log('create', $description, [
            'target_type' => get_class($model),
            'target_id' => $model->id ?? null,
            'meta' => array_merge(['data' => $model->toArray()], $meta),
        ]);
    }

    /**
     * Log update action
     *
     * @param object $model
     * @param array $oldData
     * @param string|null $description
     * @param array $meta
     * @return UserLog
     */
    public function logUpdate($model, array $oldData = [], ?string $description = null, array $meta = []): UserLog
    {
        return $this->log('update', $description, [
            'target_type' => get_class($model),
            'target_id' => $model->id ?? null,
            'meta' => array_merge([
                'before' => $oldData,
                'after' => $model->toArray(),
                'changes' => $model->getChanges(),
            ], $meta),
        ]);
    }

    /**
     * Log delete action
     *
     * @param object $model
     * @param string|null $description
     * @param array $meta
     * @return UserLog
     */
    public function logDelete($model, ?string $description = null, array $meta = []): UserLog
    {
        return $this->log('delete', $description, [
            'target_type' => get_class($model),
            'target_id' => $model->id ?? null,
            'meta' => array_merge(['data' => $model->toArray()], $meta),
        ]);
    }

    /**
     * Approve a log entry
     *
     * @param UserLog $log
     * @param string|null $note
     * @return UserLog
     */
    public function approve(UserLog $log, ?string $note = null): UserLog
    {
        $log->update([
            'status' => 'approved',
            'verified_at' => now(),
            'verified_by' => Auth::id(),
            'verification_note' => $note,
        ]);

        $log = $log->fresh();

        // Trigger event after verification
        event(new ActionVerified($log));

        return $log;
    }

    /**
     * Reject a log entry
     *
     * @param UserLog $log
     * @param string|null $note
     * @return UserLog
     */
    public function reject(UserLog $log, ?string $note = null): UserLog
    {
        $log->update([
            'status' => 'rejected',
            'verified_at' => now(),
            'verified_by' => Auth::id(),
            'verification_note' => $note,
        ]);

        $log = $log->fresh();

        // Trigger event after verification
        event(new ActionVerified($log));

        return $log;
    }

    /**
     * Generate default description based on action type
     *
     * @param string $actionType
     * @param array $options
     * @return string
     */
    protected function generateDescription(string $actionType, array $options): string
    {
        $user = Auth::user();
        $userName = $user ? $user->name : 'System';
        
        $targetName = '';
        if (isset($options['target_type'])) {
            $parts = explode('\\', $options['target_type']);
            $targetName = end($parts);
        }

        $actionMap = [
            'create' => "membuat {$targetName}",
            'update' => "mengubah {$targetName}",
            'delete' => "menghapus {$targetName}",
            'view' => "melihat {$targetName}",
            'login' => "melakukan login",
            'logout' => "melakukan logout",
            'export' => "mengekspor data {$targetName}",
            'import' => "mengimpor data {$targetName}",
        ];

        $action = $actionMap[$actionType] ?? $actionType;

        return "{$userName} {$action}";
    }
}
