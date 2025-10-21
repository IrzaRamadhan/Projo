<?php

namespace App\Http\Controllers;

use App\Models\UserLog;
use App\Services\UserLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserLogController extends Controller
{
    protected $userLogService;

    public function __construct(UserLogService $userLogService)
    {
        $this->userLogService = $userLogService;
    }

    /**
     * Display a listing of user logs
     */
    public function index(Request $request)
    {
        $query = UserLog::with(['user', 'verifier'])->latest();

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by action type
        if ($request->filled('action_type')) {
            $query->where('action_type', $request->action_type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter requires verification
        if ($request->filled('requires_verification')) {
            $query->where('requires_verification', $request->requires_verification);
        }

        $logs = $query->paginate(50);

        return view('user-logs.index', compact('logs'));
    }

    /**
     * Display the specified log
     */
    public function show(UserLog $userLog)
    {
        $userLog->load(['user', 'verifier']);
        return view('user-logs.show', compact('userLog'));
    }

    /**
     * Show pending logs that require verification
     */
    public function pending(Request $request)
    {
        $logs = UserLog::with(['user', 'verifier'])
            ->requiresVerification()
            ->pending()
            ->latest()
            ->paginate(50);

        return view('user-logs.pending', compact('logs'));
    }

    /**
     * Approve a log entry
     */
    public function approve(Request $request, UserLog $userLog)
    {
        // Check authorization
        if (!$this->canVerify($userLog)) {
            return back()->with('error', 'Anda tidak memiliki izin untuk memverifikasi log ini.');
        }

        if ($userLog->status !== 'pending') {
            return back()->with('error', 'Log ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'verification_note' => 'nullable|string|max:500',
        ]);

        $this->userLogService->approve($userLog, $request->verification_note);

        return back()->with('success', 'Log berhasil disetujui.');
    }

    /**
     * Reject a log entry
     */
    public function reject(Request $request, UserLog $userLog)
    {
        // Check authorization
        if (!$this->canVerify($userLog)) {
            return back()->with('error', 'Anda tidak memiliki izin untuk memverifikasi log ini.');
        }

        if ($userLog->status !== 'pending') {
            return back()->with('error', 'Log ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'verification_note' => 'required|string|max:500',
        ]);

        $this->userLogService->reject($userLog, $request->verification_note);

        return back()->with('success', 'Log berhasil ditolak.');
    }

    /**
     * Export logs to CSV
     */
    public function export(Request $request)
    {
        $query = UserLog::with(['user', 'verifier'])->latest();

        // Apply same filters as index
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('action_type')) {
            $query->where('action_type', $request->action_type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $logs = $query->get();

        $filename = 'user-logs-' . now()->format('Y-m-d-His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($logs) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, [
                'ID', 'Tanggal', 'User', 'Aksi', 'Target', 'Deskripsi', 
                'IP Address', 'Status', 'Verifikasi Oleh', 'Tanggal Verifikasi'
            ]);

            // Data
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->id,
                    $log->created_at->format('Y-m-d H:i:s'),
                    $log->user?->name ?? 'N/A',
                    $log->action_type,
                    $log->target_type ? class_basename($log->target_type) . ' #' . $log->target_id : 'N/A',
                    $log->description,
                    $log->ip_address,
                    $log->status,
                    $log->verifier?->name ?? 'N/A',
                    $log->verified_at?->format('Y-m-d H:i:s') ?? 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Check if current user can verify the log
     */
    protected function canVerify(UserLog $userLog): bool
    {
        $user = Auth::user();
        
        // User cannot verify their own actions
        if ($userLog->user_id === $user->id) {
            return false;
        }

        // Check if user has admin or supervisor role
        // Adjust this based on your role system
        return in_array($user->role_id, [1, 2]); // Assuming 1=admin, 2=supervisor
    }
}
