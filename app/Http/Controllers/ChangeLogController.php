<?php

namespace App\Http\Controllers;

use App\Models\UserLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChangeLogController extends Controller
{
    /**
     * Display changelog page
     */
    public function index(Request $request)
    {
        $currentUser = Auth::user();
        $query = UserLog::with(['user', 'verifier'])->latest();

        // Filter based on user role
        // Only Diskominfo can see all logs
        // Other users can only see their own logs
        if ($currentUser->role_id != 1) { // Not Diskominfo
            // Filter to show only current user's logs
            $query->where('user_id', $currentUser->id);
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

        // Search by description or user name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $logs = $query->paginate(25);

        // Get unique action types for filter (filtered by user)
        $actionTypesQuery = UserLog::select('action_type')
            ->distinct()
            ->orderBy('action_type');

        // Apply same filter to action types
        if ($currentUser->role_id != 1) { // Not Diskominfo
            $actionTypesQuery->where('user_id', $currentUser->id);
        }

        $actionTypes = $actionTypesQuery->pluck('action_type');

        return view('changelog.index', compact('logs', 'actionTypes'));
    }

    /**
     * Show detail of a specific log
     */
    public function show($id)
    {
        $currentUser = Auth::user();
        $log = UserLog::with(['user', 'verifier'])->findOrFail($id);
        
        // Check permission based on role
        // Only Diskominfo can see all logs, others can only see their own
        if ($currentUser->role_id != 1) { // Not Diskominfo
            if ($log->user_id != $currentUser->id) {
                abort(403, 'Anda tidak memiliki akses untuk melihat log ini.');
            }
        }
        
        return view('changelog.show', compact('log'));
    }
}
