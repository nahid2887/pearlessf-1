<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Company;
use App\Models\Order;
use App\Models\Task;
use App\Models\StandardCertificate;
use App\Models\AuditLog;
use App\Services\AuditLogger;

class AdminController extends Controller
{
    public function AdminDashboard()
    {
        AuditLogger::ensureInitialLogs();

        // Get statistics
        $totalUsers = User::count();
        $totalCompanies = Company::count();
        $totalOrders = Order::count();
        $ongoingTasks = Task::where('current_status', 'open')->count();

        // Certificate statistics
        $totalCertificates = StandardCertificate::count();
        $issuedCertificates = StandardCertificate::where('status', 'issued')->count();
        $draftCertificates = StandardCertificate::where('status', 'draft')->count();
        $expiredCertificates = StandardCertificate::where('status', 'expired')->count();

        // Recent certificates
        $recentCertificates = StandardCertificate::with('company')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Recent audit logs for mini audit widget
        $recentAuditLogs = AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        return view('admin.index', compact(
            'totalUsers',
            'totalCompanies',
            'totalOrders',
            'ongoingTasks',
            'totalCertificates',
            'issuedCertificates',
            'draftCertificates',
            'expiredCertificates',
            'recentCertificates',
            'recentAuditLogs'
        ));
    }

    // Logout
    public function AdminLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
