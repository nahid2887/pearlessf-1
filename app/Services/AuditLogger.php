<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use App\Models\Order;
use App\Models\Task;
use App\Models\Company;
use App\Models\StandardCertificate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLogger
{
    /**
     * Log an audit activity
     *
     * @param string $action (Created, Updated, Deleted, Status Changed, Login, Issued, etc.)
     * @param string $module (Orders, Tasks, Certificates, Companies, Users, Permissions, Mailbox)
     * @param string $description
     * @param array|null $properties
     * @param User|null $user
     * @return AuditLog
     */
    public static function log(string $action, string $module, string $description, ?array $properties = null, ?User $user = null): AuditLog
    {
        $currentUser = $user ?: Auth::user();

        return AuditLog::create([
            'user_id' => $currentUser ? $currentUser->id : null,
            'user_name' => $currentUser ? $currentUser->name : 'System',
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip_address' => Request::ip() ?? '127.0.0.1',
            'user_agent' => Request::userAgent() ?? 'System',
            'properties' => $properties,
        ]);
    }

    /**
     * If the audit_logs table is empty, seed realistic logs from existing database records
     */
    public static function ensureInitialLogs(): void
    {
        if (AuditLog::count() > 0) {
            return;
        }

        $defaultUser = User::first();
        $userName = $defaultUser ? $defaultUser->name : 'Admin';
        $userId = $defaultUser ? $defaultUser->id : 1;

        // Seed from recent standard certificates
        $certs = StandardCertificate::with('company')->orderBy('id', 'desc')->take(5)->get();
        foreach ($certs as $cert) {
            $companyName = $cert->company->name ?? 'Client';
            AuditLog::create([
                'user_id' => $userId,
                'user_name' => $userName,
                'action' => 'Created',
                'module' => 'Certificates',
                'description' => "Created Calibration Certificate #{$cert->certificate_number} for {$companyName}",
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 Chrome/128.0',
                'created_at' => $cert->created_at ?? now(),
                'updated_at' => $cert->updated_at ?? now(),
            ]);
        }

        // Seed from orders
        $orders = Order::with('company')->orderBy('id', 'desc')->take(5)->get();
        foreach ($orders as $order) {
            $comp = $order->company->name ?? 'Client';
            AuditLog::create([
                'user_id' => $userId,
                'user_name' => $userName,
                'action' => 'Created',
                'module' => 'Orders',
                'description' => "Created Order #{$order->order_number} for {$comp}",
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 Chrome/128.0',
                'created_at' => $order->created_at ?? now(),
                'updated_at' => $order->updated_at ?? now(),
            ]);
        }

        // Seed from tasks
        $tasks = Task::with('company')->orderBy('id', 'desc')->take(5)->get();
        foreach ($tasks as $task) {
            $comp = $task->company->name ?? 'Client';
            AuditLog::create([
                'user_id' => $userId,
                'user_name' => $userName,
                'action' => 'Created',
                'module' => 'Tasks',
                'description' => "Created Task for {$comp} (Status: {$task->current_status})",
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 Chrome/128.0',
                'created_at' => $task->created_at ?? now(),
                'updated_at' => $task->updated_at ?? now(),
            ]);
        }

        // Seed from companies
        $companies = Company::orderBy('id', 'desc')->take(3)->get();
        foreach ($companies as $comp) {
            AuditLog::create([
                'user_id' => $userId,
                'user_name' => $userName,
                'action' => 'Created',
                'module' => 'Companies',
                'description' => "Registered new company profile: {$comp->name}",
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 Chrome/128.0',
                'created_at' => $comp->created_at ?? now(),
                'updated_at' => $comp->updated_at ?? now(),
            ]);
        }
    }
}
