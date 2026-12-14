<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        AuditLogger::ensureInitialLogs();

        $query = AuditLog::with('user')->orderBy('created_at', 'desc');

        // Search term
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('user_name', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%")
                  ->orWhere('module', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        // Module filter
        if ($request->filled('module') && $request->module !== 'all') {
            $query->where('module', $request->module);
        }

        // Action filter
        if ($request->filled('action') && $request->action !== 'all') {
            $query->where('action', $request->action);
        }

        // User filter
        if ($request->filled('user_id') && $request->user_id !== 'all') {
            $query->where('user_id', $request->user_id);
        }

        // Date from filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Date to filter
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $perPage = $request->input('per_page', 20);
        $logs = $query->paginate($perPage)->withQueryString();

        $modules = AuditLog::select('module')->distinct()->pluck('module');
        $actions = AuditLog::select('action')->distinct()->pluck('action');
        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        // Stats
        $totalLogsCount = AuditLog::count();
        $todayLogsCount = AuditLog::whereDate('created_at', today())->count();

        return view('admin.audit_logs.index', compact(
            'logs',
            'modules',
            'actions',
            'users',
            'totalLogsCount',
            'todayLogsCount'
        ));
    }
}
