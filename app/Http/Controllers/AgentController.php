<?php

namespace App\Http\Controllers;

use App\Models\StandardCertificate;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class AgentController extends Controller
{
    public function AgentDashboard()
    {
        $agent = Auth::user();

        $assignedTasksQuery = Task::where('assigned_to', $agent->id);
        $totalAssignedTasks = (clone $assignedTasksQuery)->count();
        $completedTasks = (clone $assignedTasksQuery)->whereIn('current_status', ['completed', 'completed_without_payment'])->count();
        $ongoingTasks = (clone $assignedTasksQuery)->whereIn('current_status', ['open', 'ongoing'])->count();
        $totalCertificates = StandardCertificate::count();

        $recentTasks = Task::with(['company', 'order'])
            ->where(function ($q) use ($agent) {
                $q->where('assigned_to', $agent->id);
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Fallback to latest tasks if none explicitly assigned to this agent yet
        if ($recentTasks->isEmpty()) {
            $recentTasks = Task::with(['company', 'order'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
        }

        return view('agent.agent_dashboard', compact(
            'agent',
            'totalAssignedTasks',
            'completedTasks',
            'ongoingTasks',
            'totalCertificates',
            'recentTasks'
        ));
    }
}
