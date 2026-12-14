<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    /**
     * Display a listing of all saved invoices.
     */
    public function index(Request $request)
    {
        $query = Invoice::with(['company', 'task', 'order']);

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('task_name', 'like', "%{$search}%")
                  ->orWhere('order_number', 'like', "%{$search}%")
                  ->orWhere('receipt_no', 'like', "%{$search}%")
                  ->orWhereHas('company', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('email_primary', 'like', "%{$search}%");
                  });
            });
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate(15);
        $invoices->appends($request->only(['payment_status', 'search']));

        $stats = [
            'total_count' => Invoice::count(),
            'total_billed' => (float) Invoice::sum('total_amount'),
            'total_paid' => (float) Invoice::sum('paid_amount'),
            'total_due' => (float) Invoice::sum('due_amount'),
        ];

        return view('invoices.index', compact('invoices', 'stats'));
    }

    /**
     * Display a specific invoice.
     */
    public function show($id)
    {
        $invoice = Invoice::with(['company', 'task', 'order', 'creator'])->findOrFail($id);
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Download or stream the invoice PDF.
     */
    public function downloadPdf(Request $request, $id)
    {
        $invoice = Invoice::with(['company', 'task', 'order'])->findOrFail($id);

        if (!$invoice->pdf_path || !Storage::disk('public')->exists($invoice->pdf_path)) {
            InvoiceService::regeneratePdf($invoice);
            $invoice->refresh();
        }

        $fullPath = Storage::disk('public')->path($invoice->pdf_path);
        $fileName = $invoice->invoice_number . '.pdf';

        if ($request->boolean('inline')) {
            return response()->file($fullPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            ]);
        }

        return response()->download($fullPath, $fileName);
    }

    /**
     * Mark an invoice as paid and sync the linked task.
     */
    public function markPaid($id)
    {
        $invoice = Invoice::with('task')->findOrFail($id);

        $invoice->update([
            'paid_amount' => $invoice->total_amount,
            'due_amount' => 0,
            'payment_status' => 'paid',
        ]);

        if ($invoice->task) {
            $invoice->task->update([
                'payment_status' => 'paid',
                'initial_payment' => $invoice->task->total_payment,
                'current_status' => 'completed',
                'completed_at' => $invoice->task->completed_at ?: now(),
            ]);
        }

        InvoiceService::regeneratePdf($invoice);

        return redirect()->back()->with('success', "Invoice {$invoice->invoice_number} marked as Paid! Paid Invoice PDF & Certificate PDF are being sent to the company owner.");
    }

    /**
     * Resend the invoice email to the company owner's email and log in Mailbox.
     */
    public function resendEmail($id)
    {
        $invoice = Invoice::with(['company', 'task', 'order'])->findOrFail($id);

        $task = $invoice->task;
        if (!$task) {
            return redirect()->back()->with('error', 'Linked task no longer exists for this invoice.');
        }

        $result = $invoice->payment_status === 'paid'
            ? InvoiceService::sendPaidInvoiceAndCertificateEmail($task, $invoice, Auth::id())
            : InvoiceService::sendWorkCompletedEmail($task, $invoice, Auth::id());

        if ($result['email']) {
            return redirect()->back()->with('success', "Invoice {$invoice->invoice_number}: " . $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }

    /**
     * Delete an invoice (admin only).
     */
    public function destroy($id)
    {
        if (!Auth::user() || Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Only administrators can delete invoices.');
        }

        $invoice = Invoice::findOrFail($id);

        if ($invoice->pdf_path && Storage::disk('public')->exists($invoice->pdf_path)) {
            Storage::disk('public')->delete($invoice->pdf_path);
        }

        $invoiceNumber = $invoice->invoice_number;
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', "Invoice {$invoiceNumber} deleted successfully.");
    }
}
