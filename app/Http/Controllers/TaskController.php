<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Company;
use App\Models\User;
use App\Models\TaskActivity;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks.
     * ALL authenticated users can see ALL tasks
     */
    public function index(Request $request)
    {
        $query = Task::with(['company', 'assignedTo', 'assignedBy', 'activities', 'invoice']);

        // Filter by status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('current_status', $request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status') && !empty($request->payment_status)) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by month
        if ($request->has('month') && !empty($request->month)) {
            $query->whereMonth('created_at', $request->month);
        }

        // Filter by year
        if ($request->has('year') && !empty($request->year)) {
            $query->whereYear('created_at', $request->year);
        }

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('task_name', 'like', "%{$search}%")
                    ->orWhere('order_number', 'like', "%{$search}%")
                    ->orWhere('order_name', 'like', "%{$search}%");
            });
        }

        $tasks = $query->orderBy('created_at', 'desc')->paginate(15);
        $tasks->appends($request->only(['status', 'payment_status', 'month', 'year', 'search']));

        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show form for creating new task.
     */
    public function create()
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Only administrators can create tasks.');
        }

        $companies = Company::orderBy('name')->get();
        $users = User::whereIn('role', ['agent', 'user'])->orderBy('name')->get();
        $orders = \App\Models\Order::doesntHave('tasks')->with('company')->orderBy('id', 'desc')->get();

        return view('tasks.create', compact('companies', 'users', 'orders'));
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request)
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Only administrators can create tasks.');
        }

        $request->validate([
            'task_name' => 'required|string|max:255',
            'order_id' => 'nullable|exists:orders,id',
            'order_number' => 'nullable|string|max:255',
            'order_name' => 'nullable|string|max:255',
            'certificate_number' => 'nullable|string|max:255',
            'receipt_no' => 'nullable|string|max:255',
            'company_id' => 'nullable|exists:companies,id',
            'assigned_to' => 'nullable|exists:users,id',
            'payment_status' => 'required|in:due,paid,partial_paid,unpaid',
            'total_payment' => 'required|numeric|min:0',
            'initial_payment' => 'required|numeric|min:0',
            'current_status' => 'required|in:open,ongoing,closed_by_owner,completed_without_payment,completed',
            'due_date' => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        $dueDate = $request->due_date;
        if ($request->filled('order_id')) {
            $linkedOrder = \App\Models\Order::find($request->order_id);
            if ($linkedOrder && $linkedOrder->due_date) {
                $dueDate = $linkedOrder->due_date->format('Y-m-d');
            }
        }

        $receiptNo = $request->receipt_no;
        if (empty($receiptNo) && $request->filled('company_id')) {
            $receiptNo = \App\Services\CertificateNumberService::generateReceiptNumber(
                $request->company_id,
                $dueDate ?: now(),
                $request->order_id
            );
        }

        $task = Task::create([
            'order_id' => $request->order_id,
            'task_name' => $request->task_name,
            'order_number' => $request->order_number,
            'order_name' => $request->order_name,
            'certificate_number' => null,
            'receipt_no' => $receiptNo,
            'company_id' => $request->company_id,
            'assigned_to' => $request->assigned_to,
            'assigned_by' => Auth::user()->id,
            'payment_status' => $request->payment_status,
            'total_payment' => $request->total_payment,
            'initial_payment' => $request->initial_payment,
            'current_status' => $request->current_status,
            'due_date' => $dueDate,
            'description' => $request->description,
        ]);

        // Log activity
        $task->logActivity('created', Auth::user()->id);

        $extraMsg = '';
        if (in_array($task->current_status, ['completed', 'completed_without_payment'], true)) {
            $task->update(['completed_at' => now()]);
            $notify = $this->notifyClientOnStatusChange($task, 'open', $task->current_status);
            if (!empty($notify)) {
                $extraMsg = ' ' . $notify;
            }
        }

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!' . $extraMsg);
    }

    /**
     * Display the specified task.
     * ALL authenticated users can view ANY task
     */
    public function show($id)
    {
        $task = Task::with(['company', 'order', 'assignedTo', 'assignedBy', 'activities.user'])->findOrFail($id);
        $certificate = null;
        if ($task->certificate_number) {
            $certificate = \App\Models\StandardCertificate::where('certificate_number', $task->certificate_number)->first();
        } elseif ($task->order_number) {
            $certificate = \App\Models\StandardCertificate::where('certificate_number', 'like', "%{$task->order_number}%")->first();
        }
        return view('tasks.show', compact('task', 'certificate'));
    }

    /**
     * Show form for editing task.
     */
    public function edit($id)
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Only administrators can edit tasks.');
        }

        $task = Task::findOrFail($id);
        $companies = Company::orderBy('name')->get();
        $users = User::whereIn('role', ['agent', 'user'])->orderBy('name')->get();
        $orders = \App\Models\Order::where(function ($query) use ($task) {
            $query->doesntHave('tasks');
            if ($task->order_id) {
                $query->orWhere('id', $task->order_id);
            }
        })->with('company')->orderBy('id', 'desc')->get();

        return view('tasks.edit', compact('task', 'companies', 'users', 'orders'));
    }

    /**
     * Update the specified task.
     */
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        // Admin can update everything
        if (Auth::user()->role === 'admin') {
            $request->validate([
                'task_name' => 'required|string|max:255',
                'order_id' => 'nullable|exists:orders,id',
                'order_number' => 'nullable|string|max:255',
                'order_name' => 'nullable|string|max:255',
                'certificate_number' => 'nullable|string|max:255',
                'receipt_no' => 'nullable|string|max:255',
                'company_id' => 'nullable|exists:companies,id',
                'assigned_to' => 'nullable|exists:users,id',
                'payment_status' => 'required|in:due,paid,partial_paid,unpaid',
                'total_payment' => 'required|numeric|min:0',
                'initial_payment' => 'required|numeric|min:0',
                'current_status' => 'required|in:open,ongoing,closed_by_owner,completed_without_payment,completed',
                'due_date' => 'nullable|date',
                'description' => 'nullable|string',
            ]);

            $oldStatus = $task->current_status;

            $taskData = $request->all();
            if ($request->filled('company_id') && empty($taskData['receipt_no'])) {
                $taskData['receipt_no'] = \App\Services\CertificateNumberService::generateReceiptNumber(
                    $request->company_id,
                    $request->due_date ?: now(),
                    $request->order_id
                );
            }

            $task->update($taskData);

            if (in_array($request->current_status, ['completed', 'completed_without_payment'], true)) {
                $task->update(['completed_at' => $task->completed_at ?: now()]);
            }

            // Log activity if status changed
            $extraMsg = '';
            if ($oldStatus !== $request->current_status) {
                $task->logActivity('status_updated', Auth::user()->id, $oldStatus, $request->current_status);
                $notify = $this->notifyClientOnStatusChange($task->fresh(), $oldStatus, $request->current_status);
                if (!empty($notify)) {
                    $extraMsg = ' ' . $notify;
                }
            }

            return redirect()->route('tasks.index')->with('success', 'Task updated successfully!' . $extraMsg);
        }

        // Non-admin can only update status
        $request->validate([
            'current_status' => 'required|in:open,ongoing,closed_by_owner,completed_without_payment,completed',
        ]);

        $oldStatus = $task->current_status;
        $task->update(['current_status' => $request->current_status]);

        if (in_array($request->current_status, ['completed', 'completed_without_payment'], true)) {
            $task->update(['completed_at' => $task->completed_at ?: now()]);
            $task->logActivity('completed', Auth::user()->id, $oldStatus, $request->current_status);
        } else {
            $task->logActivity('status_updated', Auth::user()->id, $oldStatus, $request->current_status);
        }

        $extraMsg = '';
        if ($oldStatus !== $request->current_status) {
            $notify = $this->notifyClientOnStatusChange($task->fresh(), $oldStatus, $request->current_status);
            if (!empty($notify)) {
                $extraMsg = ' ' . $notify;
            }
        }

        return redirect()->route('tasks.show', $task->id)->with('success', 'Task status updated successfully!' . $extraMsg);
    }

    /**
     * Remove the specified task.
     */
    public function destroy($id)
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Only administrators can delete tasks.');
        }

        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }

    /**
     * Update task status (and optionally payment status) - ALL authenticated users can update
     */
    public function updateStatus(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $request->validate([
            'current_status' => 'required|in:open,ongoing,closed_by_owner,completed_without_payment,completed',
            'payment_status' => 'nullable|in:due,paid,partial_paid,unpaid',
        ]);

        $oldStatus = $task->current_status;
        $newStatus = $request->current_status;
        $oldPayment = $task->payment_status;
        $newPayment = $request->filled('payment_status') ? $request->payment_status : $oldPayment;

        $updateData = ['current_status' => $newStatus];

        if ($request->filled('payment_status') && $newPayment !== $oldPayment) {
            $updateData['payment_status'] = $newPayment;
            if ($newPayment === 'paid') {
                $updateData['initial_payment'] = $task->total_payment;
            } elseif (in_array($newPayment, ['due', 'unpaid'], true) && (float) $task->initial_payment >= (float) $task->total_payment) {
                $updateData['initial_payment'] = 0;
            }
        }

        if (in_array($newStatus, ['completed', 'completed_without_payment'], true)) {
            $updateData['completed_at'] = $task->completed_at ?: now();
        }

        $task->update($updateData);

        if (in_array($newStatus, ['completed', 'completed_without_payment'], true)) {
            $task->logActivity('completed', Auth::user()->id, $oldStatus, $newStatus);
        } elseif ($oldStatus !== $newStatus) {
            $task->logActivity('status_updated', Auth::user()->id, $oldStatus, $newStatus);
        }

        if ($oldPayment !== $newPayment) {
            $task->logActivity(
                'status_updated',
                Auth::user()->id,
                $oldPayment,
                $newPayment,
                'Payment status updated from ' . ucfirst(str_replace('_', ' ', $oldPayment)) . ' to ' . ucfirst(str_replace('_', ' ', $newPayment))
            );
        }

        $extraMsg = '';
        if ($oldStatus !== $newStatus) {
            $notify = $this->notifyClientOnStatusChange($task->fresh(), $oldStatus, $newStatus);
            if (!empty($notify)) {
                $extraMsg = ' ' . $notify;
            }
        } elseif ($oldPayment !== $newPayment && in_array($newStatus, ['completed', 'completed_without_payment'], true)) {
            $extraMsg = $newPayment === 'paid'
                ? ' Paid Invoice PDF & Certificate PDF are being sent to the company owner (check Pages → Invoice & Mailbox → Sent).'
                : ' Due Invoice PDF is being updated and sent to the company owner (check Pages → Invoice & Mailbox → Sent).';
        }

        return redirect()->back()
            ->with('success', "Task updated: Status is " . ucfirst(str_replace('_', ' ', $newStatus)) . ", Payment is " . ucfirst(str_replace('_', ' ', $newPayment)) . '.' . $extraMsg);
    }

    /**
     * Update payment status directly from the Tasks list (/tasks).
     */
    public function updatePaymentStatus(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $request->validate([
            'payment_status' => 'required|in:due,paid,partial_paid,unpaid',
        ]);

        $oldPayment = $task->payment_status;
        $newPayment = $request->payment_status;

        if ($oldPayment === $newPayment) {
            return redirect()->back();
        }

        $updateData = ['payment_status' => $newPayment];
        if ($newPayment === 'paid') {
            $updateData['initial_payment'] = $task->total_payment;
            if ($task->current_status === 'completed_without_payment') {
                $updateData['current_status'] = 'completed';
                $updateData['completed_at'] = $task->completed_at ?: now();
            }
        } elseif (in_array($newPayment, ['due', 'unpaid'], true) && (float) $task->initial_payment >= (float) $task->total_payment) {
            $updateData['initial_payment'] = 0;
        }

        $task->update($updateData);
        $task->logActivity(
            'status_updated',
            Auth::id(),
            $oldPayment,
            $newPayment,
            'Payment status updated from ' . ucfirst(str_replace('_', ' ', $oldPayment)) . ' to ' . ucfirst(str_replace('_', ' ', $newPayment))
        );

        $isCompleted = in_array($task->current_status, ['completed', 'completed_without_payment'], true);
        if ($isCompleted && $newPayment === 'paid') {
            $msg = "Payment status changed to Paid for \"{$task->task_name}\"! Paid Invoice PDF and Certificate PDF are being sent to the company owner (check Pages → Invoice & Mailbox → Sent).";
        } elseif ($isCompleted) {
            $msg = "Payment status changed to " . ucfirst(str_replace('_', ' ', $newPayment)) . " for \"{$task->task_name}\"! Invoice has been created/updated and emailed to the company owner (check Pages → Invoice & Mailbox → Sent).";
        } else {
            $msg = "Payment status updated to " . ucfirst(str_replace('_', ' ', $newPayment)) . " for \"{$task->task_name}\".";
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Mark a task's payment as completed (Due -> Paid).
     * Automatically updates/creates the Paid Invoice PDF and emails BOTH Paid Invoice PDF & Certificate PDF to the company owner.
     */
    public function completePayment($id)
    {
        $task = Task::findOrFail($id);
        $oldPaymentStatus = $task->payment_status;

        $task->update([
            'payment_status' => 'paid',
            'initial_payment' => $task->total_payment,
            'current_status' => 'completed',
            'completed_at' => $task->completed_at ?: now(),
        ]);

        $task->logActivity(
            'status_updated',
            Auth::id(),
            $oldPaymentStatus,
            'paid',
            'Payment marked as completed (Due -> Paid)'
        );

        return redirect()->back()->with(
            'success',
            "Payment completed for \"{$task->task_name}\"! Paid Invoice PDF and Certificate PDF are being sent to the company owner (check Pages → Invoice & Mailbox → Sent)."
        );
    }

    /**
     * Trigger status email to client company.
     * When a task is completed:
     *  - If payment is due, automatically generate & save an Invoice + PDF and send a "Work Completed + Invoice" email.
     *  - If payment is paid, send a "Work Completed" email.
     */
    protected function notifyClientOnStatusChange(Task $task, $oldStatus, $newStatus): ?string
    {
        if (in_array($newStatus, ['completed', 'completed_without_payment'], true)) {
            // Handled automatically by Task model event (App\Models\Task::booted)
            if (InvoiceService::isPaymentDue($task)) {
                return 'Payment is due: an invoice is being created and emailed to the company (see Pages → Invoice & Mailbox → Sent).';
            }
            return 'Work completed email is being sent to the company (see Mailbox → Sent).';
        }

        $company = $task->company;
        if (!$company) return null;

        $clientEmail = $company->email_primary ?: $company->email_alternative;
        if (!$clientEmail) return null;

        $certificate = null;
        if ($task->certificate_number) {
            $certificate = \App\Models\StandardCertificate::where('certificate_number', $task->certificate_number)->first();
        } elseif ($task->order_number) {
            $certificate = \App\Models\StandardCertificate::where('certificate_number', 'like', "%{$task->order_number}%")->first();
        }

        $subject = "Task Status Update: " . $task->task_name . " [" . ucfirst(str_replace('_', ' ', $newStatus)) . "]";
        $body = "Dear " . $company->name . ",\n\nYour task \"" . $task->task_name . "\" (Order #" . ($task->order_number ?: 'N/A') . ") status has been updated to: " . strtoupper(str_replace('_', ' ', $newStatus)) . ".\n";

        if ($certificate) {
            $body .= "\nYour Calibration Certificate (" . $certificate->certificate_number . ") is available.\nCalibration Date: " . ($certificate->certificate_date ? $certificate->certificate_date->format('d-M-Y') : 'N/A') . "\nDue Date: " . ($certificate->next_calibration_date ? $certificate->next_calibration_date->format('d-M-Y') : 'N/A') . "\nDownload: " . route('certificates.download', $certificate->id) . "\n";
        }

        $body .= "\nBest regards,\nPeerless Calibration Services Ltd.";

        \App\Models\Email::create([
            'user_id' => Auth::id(),
            'company_id' => $company->id,
            'certificate_id' => $certificate ? $certificate->id : null,
            'to_email' => $clientEmail,
            'to_name' => $company->name,
            'from_email' => Auth::user() ? Auth::user()->email : 'noreply@peerless.com',
            'from_name' => 'Peerless Calibration Services',
            'subject' => $subject,
            'body' => $body,
            'folder' => 'sent',
            'label' => $certificate ? 'Certificate' : 'Work',
            'is_read' => true,
        ]);

        try {
            if ($certificate) {
                \Illuminate\Support\Facades\Mail::to($clientEmail)->send(new \App\Mail\CertificateReadyMail($certificate, $company, $task, $body));
            } else {
                \Illuminate\Support\Facades\Mail::raw($body, function ($m) use ($clientEmail, $subject) {
                    $m->to($clientEmail)->subject($subject);
                });
            }
        } catch (\Exception $e) {
            // Logged in mailbox
        }

        return null;
    }

    /**
     * Export tasks as CSV with applied filters
     */
    public function exportCsv(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access.');
        }

        $query = Task::with(['company', 'assignedTo', 'assignedBy']);

        // Apply same filters as index
        if ($request->has('status') && !empty($request->status)) {
            $query->where('current_status', $request->status);
        }

        if ($request->has('payment_status') && !empty($request->payment_status)) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->has('month') && !empty($request->month)) {
            $query->whereMonth('created_at', $request->month);
        }

        if ($request->has('year') && !empty($request->year)) {
            $query->whereYear('created_at', $request->year);
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('task_name', 'like', "%{$search}%")
                    ->orWhere('order_number', 'like', "%{$search}%")
                    ->orWhere('order_name', 'like', "%{$search}%");
            });
        }

        $tasks = $query->orderBy('created_at', 'desc')->get();

        $filename = "tasks_" . date('Y-m-d_His') . ".csv";
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // Add headers
        fputcsv($handle, ['ID', 'Task Name', 'Order Number', 'Order Name', 'Company', 'Assigned To', 'Assigned By', 'Payment Status', 'Total Payment', 'Initial Payment', 'Payable Amount', 'Task Status', 'Created Date', 'Due Date', 'Completed At', 'Description']);

        // Add data
        foreach ($tasks as $task) {
            fputcsv($handle, [
                $task->id,
                $task->task_name,
                $task->order_number,
                $task->order_name,
                $task->company->name ?? 'N/A',
                $task->assignedTo->name ?? 'Unassigned',
                $task->assignedBy->name ?? 'N/A',
                $task->payment_status,
                $task->total_payment,
                $task->initial_payment,
                $task->payable_amount,
                $task->current_status,
                $task->created_at ? $task->created_at->format('Y-m-d') : 'N/A',
                $task->due_date ? $task->due_date->format('Y-m-d') : 'N/A',
                $task->completed_at ? $task->completed_at->format('Y-m-d') : 'N/A',
                $task->description,
            ]);
        }

        fclose($handle);
        exit;
    }
}
