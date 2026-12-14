<?php

namespace App\Services;

use App\Models\Email;
use App\Models\Invoice;
use App\Models\StandardCertificate;
use App\Models\Task;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class InvoiceService
{
    /**
     * Entry point when a task is completed.
     *  - Payment due  -> create/save invoice + PDF, email it (NO certificate attached).
     *  - Payment paid -> create/save PAID invoice + PDF, email BOTH Paid Invoice PDF and Certificate PDF.
     */
    public static function handleTaskCompleted(Task $task, ?int $userId = null): array
    {
        if (self::isPaymentDue($task)) {
            $invoice = self::createOrUpdateForTask($task, $userId);
            return self::sendWorkCompletedEmail($task, $invoice, $userId);
        }

        return self::handlePaymentCompleted($task, $userId);
    }

    /**
     * Entry point when a completed task's payment is completed (Due -> Paid).
     * Creates/updates the Invoice as PAID, regenerates its PDF with PAID stamp,
     * and emails BOTH the Paid Invoice PDF and the Calibration Certificate PDF to the company owner.
     */
    public static function handlePaymentCompleted(Task $task, ?int $userId = null): array
    {
        $task->loadMissing(['company', 'order']);

        $totalAmount = (float) ($task->total_payment ?? 0);
        $invoice = Invoice::where('task_id', $task->id)->first();

        if (!$invoice) {
            $invoice = Invoice::create([
                'invoice_number' => Invoice::generateInvoiceNumber(),
                'task_id' => $task->id,
                'order_id' => $task->order_id,
                'company_id' => $task->company_id,
                'created_by' => $userId,
                'task_name' => $task->task_name,
                'order_number' => $task->order_number ?: ($task->order->order_number ?? null),
                'receipt_no' => $task->receipt_no,
                'total_amount' => $totalAmount,
                'paid_amount' => $totalAmount,
                'due_amount' => 0,
                'payment_status' => 'paid',
                'invoice_date' => now()->toDateString(),
                'due_date' => $task->due_date ? $task->due_date->toDateString() : now()->toDateString(),
                'notes' => $task->description,
            ]);
        } else {
            $invoice->update([
                'order_id' => $task->order_id,
                'company_id' => $task->company_id,
                'task_name' => $task->task_name,
                'order_number' => $task->order_number ?: ($task->order->order_number ?? null),
                'receipt_no' => $task->receipt_no,
                'total_amount' => $totalAmount,
                'paid_amount' => $totalAmount,
                'due_amount' => 0,
                'payment_status' => 'paid',
                'notes' => $task->description,
            ]);
        }

        self::regeneratePdf($invoice);
        $invoice = $invoice->fresh(['company', 'task', 'order']);

        return self::sendPaidInvoiceAndCertificateEmail($task, $invoice, $userId);
    }

    /**
     * Send email with BOTH the Paid Invoice PDF and the Calibration Certificate PDF attached.
     */
    public static function sendPaidInvoiceAndCertificateEmail(Task $task, Invoice $invoice, ?int $userId = null): array
    {
        $task->loadMissing(['company', 'order']);
        $company = $task->company;

        if (!$company) {
            return [
                'sent' => false,
                'invoice' => $invoice,
                'email' => null,
                'message' => 'Task has no linked company.',
            ];
        }

        $clientEmail = $company->email_primary ?: $company->email_alternative;
        if (!$clientEmail) {
            return [
                'sent' => false,
                'invoice' => $invoice,
                'email' => null,
                'message' => 'Company has no primary or alternative email address.',
            ];
        }

        if (!$invoice->pdf_path || !Storage::disk('public')->exists($invoice->pdf_path)) {
            self::regeneratePdf($invoice);
            $invoice->refresh();
        }

        $attachments = [
            [
                'path' => $invoice->pdf_path,
                'name' => $invoice->invoice_number . '.pdf',
                'is_invoice' => true,
            ],
        ];

        $certificate = $task->latestCertificate();
        if (!$certificate && $task->order_number) {
            $certificate = StandardCertificate::where('certificate_number', 'like', "%{$task->order_number}%")->first();
        }

        $hasCertPdf = false;
        if ($certificate && $certificate->pdf_path && Storage::disk('public')->exists($certificate->pdf_path)) {
            $attachments[] = [
                'path' => $certificate->pdf_path,
                'name' => $certificate->original_filename ?? ('certificate_' . $certificate->certificate_number . '.pdf'),
                'is_certificate' => true,
            ];
            $hasCertPdf = true;
        }

        $sender = Auth::user();
        $fromEmail = $sender ? $sender->email : config('mail.from.address', 'noreply@peerless.com');
        $fromName = 'Peerless Calibration Services';

        $subject = $certificate
            ? "Payment Completed - Paid Invoice ({$invoice->invoice_number}) & Certificate ({$certificate->certificate_number}): {$task->task_name}"
            : "Payment Completed - Paid Invoice ({$invoice->invoice_number}): {$task->task_name}";

        $body = "Dear {$company->name},\n\n"
            . "Thank you! Your payment for task \"{$task->task_name}\" (Order #" . ($task->order_number ?: 'N/A') . ") has been COMPLETED.\n\n"
            . "Payment & Invoice Summary:\n"
            . "- Invoice Number: {$invoice->invoice_number}\n"
            . "- Total Amount: BDT " . number_format((float) $invoice->total_amount, 2) . "\n"
            . "- Paid Amount: BDT " . number_format((float) $invoice->paid_amount, 2) . "\n"
            . "- Balance Due: BDT 0.00 (PAID)\n";

        if ($certificate) {
            $body .= "\nCalibration Certificate Details:\n"
                . "- Certificate Number: {$certificate->certificate_number}\n"
                . "- Calibration Date: " . ($certificate->certificate_date ? $certificate->certificate_date->format('d-M-Y') : 'N/A') . "\n"
                . "- Recommended Due Date: " . ($certificate->next_calibration_date ? $certificate->next_calibration_date->format('d-M-Y') : 'N/A') . "\n";
        }

        $body .= "\nAttached Documents:\n"
            . "1. Completed Payment Invoice PDF ({$invoice->invoice_number}.pdf)\n";
        if ($hasCertPdf) {
            $body .= "2. Official Calibration Certificate PDF ({$certificate->certificate_number})\n";
        }

        $body .= "\nThank you for your business.\n\nBest regards,\nPeerless Calibration Services Ltd.";

        $emailRecord = Email::create([
            'user_id' => $userId ?? Auth::id(),
            'company_id' => $company->id,
            'certificate_id' => $certificate ? $certificate->id : null,
            'to_email' => $clientEmail,
            'to_name' => $company->name,
            'from_email' => $fromEmail,
            'from_name' => $fromName,
            'subject' => $subject,
            'body' => $body,
            'folder' => 'sent',
            'label' => $certificate ? 'Certificate' : 'Invoice',
            'is_read' => true,
            'attachments' => $attachments,
        ]);

        $smtpOk = false;
        $smtpError = null;
        try {
            Mail::raw($body, function ($msg) use ($clientEmail, $subject, $attachments) {
                $msg->to($clientEmail)->subject($subject);

                foreach ($attachments as $att) {
                    $fullPath = Storage::disk('public')->path($att['path']);
                    if (file_exists($fullPath)) {
                        $msg->attach($fullPath, ['as' => $att['name']]);
                    }
                }
            });
            $smtpOk = true;
        } catch (\Exception $e) {
            $smtpError = $e->getMessage();
        }

        $invoice->update([
            'email_sent' => true,
            'email_sent_at' => now(),
        ]);

        return [
            'sent' => $smtpOk,
            'invoice' => $invoice,
            'email' => $emailRecord,
            'message' => $smtpOk
                ? "Paid invoice & certificate email sent to {$clientEmail} and saved in Mailbox."
                : "Paid invoice & certificate email saved in Mailbox (SMTP warning: {$smtpError}).",
        ];
    }
    /**
     * Determine whether a task has a payment due.
     */
    public static function isPaymentDue(Task $task): bool
    {
        if ($task->current_status === 'completed_without_payment') {
            return true;
        }

        if (in_array($task->payment_status, ['due', 'unpaid', 'partial_paid'], true)) {
            return true;
        }

        $dueAmount = max(0, (float) $task->total_payment - (float) $task->initial_payment);
        return $dueAmount > 0 && $task->payment_status !== 'paid';
    }

    /**
     * Create (or update existing) invoice for a task and generate its PDF.
     */
    public static function createOrUpdateForTask(Task $task, ?int $userId = null): Invoice
    {
        $task->loadMissing(['company', 'order']);

        $totalAmount = (float) ($task->total_payment ?? 0);
        $paidAmount = (float) ($task->initial_payment ?? 0);
        $dueAmount = max(0, $totalAmount - $paidAmount);

        $paymentStatus = $task->payment_status ?: ($dueAmount > 0 ? ($paidAmount > 0 ? 'partial_paid' : 'due') : 'paid');
        if ($task->current_status === 'completed_without_payment' && $paymentStatus === 'paid') {
            $paymentStatus = 'due';
        }

        $invoice = Invoice::where('task_id', $task->id)->first();

        if (!$invoice) {
            $invoice = Invoice::create([
                'invoice_number' => Invoice::generateInvoiceNumber(),
                'task_id' => $task->id,
                'order_id' => $task->order_id,
                'company_id' => $task->company_id,
                'created_by' => $userId,
                'task_name' => $task->task_name,
                'order_number' => $task->order_number ?: ($task->order->order_number ?? null),
                'receipt_no' => $task->receipt_no,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'due_amount' => $dueAmount,
                'payment_status' => $paymentStatus,
                'invoice_date' => now()->toDateString(),
                'due_date' => $task->due_date ? $task->due_date->toDateString() : now()->addDays(15)->toDateString(),
                'notes' => $task->description,
            ]);
        } else {
            $invoice->update([
                'order_id' => $task->order_id,
                'company_id' => $task->company_id,
                'task_name' => $task->task_name,
                'order_number' => $task->order_number ?: ($task->order->order_number ?? null),
                'receipt_no' => $task->receipt_no,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'due_amount' => $dueAmount,
                'payment_status' => $paymentStatus,
                'due_date' => $task->due_date ? $task->due_date->toDateString() : $invoice->due_date,
                'notes' => $task->description,
            ]);
        }

        self::regeneratePdf($invoice);

        return $invoice->fresh(['company', 'task', 'order']);
    }

    /**
     * Render and save the invoice PDF to public storage.
     */
    public static function regeneratePdf(Invoice $invoice): string
    {
        $invoice->loadMissing(['company', 'task', 'order']);

        $pdf = Pdf::loadView('invoices.pdf', [
            'invoice' => $invoice,
            'company' => $invoice->company,
            'task' => $invoice->task,
        ])->setPaper('a4', 'portrait');

        $safeNumber = preg_replace('/[^A-Za-z0-9_\-]/', '_', $invoice->invoice_number);
        $relativePath = 'invoices/' . $safeNumber . '.pdf';

        Storage::disk('public')->put($relativePath, $pdf->output());

        if ($invoice->pdf_path !== $relativePath) {
            $invoice->update(['pdf_path' => $relativePath]);
        }

        return $relativePath;
    }

    /**
     * Send work completed email to the company owner's email.
     * If an Invoice is provided, attaches the invoice PDF and includes payment due details.
     * Always logs the email in the Mailbox (`emails` table) so it can be checked there.
     *
     * @return array{sent: bool, invoice: ?Invoice, email: ?Email, message: string}
     */
    public static function sendWorkCompletedEmail(Task $task, ?Invoice $invoice = null, ?int $userId = null): array
    {
        $task->loadMissing(['company', 'order']);
        $company = $task->company;

        if (!$company) {
            return [
                'sent' => false,
                'invoice' => $invoice,
                'email' => null,
                'message' => 'Task has no linked company.',
            ];
        }

        $clientEmail = $company->email_primary ?: $company->email_alternative;
        if (!$clientEmail) {
            return [
                'sent' => false,
                'invoice' => $invoice,
                'email' => null,
                'message' => 'Company has no primary or alternative email address.',
            ];
        }

        $certificate = $task->latestCertificate();
        if (!$certificate && $task->order_number) {
            $certificate = StandardCertificate::where('certificate_number', 'like', "%{$task->order_number}%")->first();
        }

        $attachments = [];
        $sender = Auth::user();
        $fromEmail = $sender ? $sender->email : config('mail.from.address', 'noreply@peerless.com');
        $fromName = 'Peerless Calibration Services';

        if ($invoice) {
            if (!$invoice->pdf_path || !Storage::disk('public')->exists($invoice->pdf_path)) {
                self::regeneratePdf($invoice);
                $invoice->refresh();
            }

            $pdfFilename = $invoice->invoice_number . '.pdf';
            $attachments[] = [
                'path' => $invoice->pdf_path,
                'name' => $pdfFilename,
                'is_invoice' => true,
            ];

            $subject = "Work Completed & Invoice ({$invoice->invoice_number}): {$task->task_name}";
            $body = "Dear {$company->name},\n\n"
                . "We are pleased to inform you that your calibration work/task \"{$task->task_name}\" (Order #" . ($task->order_number ?: 'N/A') . ") has been COMPLETED.\n\n"
                . "However, payment for this task is currently due. Please find the attached invoice ({$invoice->invoice_number}) for your reference:\n"
                . "- Invoice Number: {$invoice->invoice_number}\n"
                . "- Total Amount: " . number_format((float) $invoice->total_amount, 2) . "\n"
                . "- Paid Amount: " . number_format((float) $invoice->paid_amount, 2) . "\n"
                . "- Due Amount: " . number_format((float) $invoice->due_amount, 2) . "\n"
                . "- Due Date: " . ($invoice->due_date ? $invoice->due_date->format('d-M-Y') : 'On Receipt') . "\n\n"
                . "Please settle the due payment at your earliest convenience.\n\n"
                . "Best regards,\nPeerless Calibration Services Ltd.";

            $label = 'Invoice';
        } else {
            $subject = "Work Completed: {$task->task_name}";
            $body = "Dear {$company->name},\n\n"
                . "We are pleased to inform you that your calibration work/task \"{$task->task_name}\" (Order #" . ($task->order_number ?: 'N/A') . ") has been COMPLETED.\n";

            if ($certificate) {
                $body .= "\nYour Calibration Certificate ({$certificate->certificate_number}) is ready.\n"
                    . "Calibration Date: " . ($certificate->certificate_date ? $certificate->certificate_date->format('d-M-Y') : 'N/A') . "\n"
                    . "Due Date: " . ($certificate->next_calibration_date ? $certificate->next_calibration_date->format('d-M-Y') : 'N/A') . "\n"
                    . "Download: " . route('certificates.download', $certificate->id) . "\n";

                if ($certificate->pdf_path && Storage::disk('public')->exists($certificate->pdf_path)) {
                    $attachments[] = [
                        'path' => $certificate->pdf_path,
                        'name' => $certificate->original_filename ?? ('certificate_' . $certificate->certificate_number . '.pdf'),
                        'is_certificate' => true,
                    ];
                }
            }

            $body .= "\nThank you for working with us.\n\nBest regards,\nPeerless Calibration Services Ltd.";
            $label = $certificate ? 'Certificate' : 'Work';
        }

        // Save in Mailbox (emails table)
        $emailRecord = Email::create([
            'user_id' => $userId ?? Auth::id(),
            'company_id' => $company->id,
            'certificate_id' => (!$invoice && $certificate) ? $certificate->id : null,
            'to_email' => $clientEmail,
            'to_name' => $company->name,
            'from_email' => $fromEmail,
            'from_name' => $fromName,
            'subject' => $subject,
            'body' => $body,
            'folder' => 'sent',
            'label' => $label,
            'is_read' => true,
            'attachments' => !empty($attachments) ? $attachments : null,
        ]);

        // Send via Laravel Mailer with attachments
        $smtpOk = false;
        $smtpError = null;
        try {
            Mail::raw($body, function ($msg) use ($clientEmail, $subject, $attachments) {
                $msg->to($clientEmail)->subject($subject);

                foreach ($attachments as $att) {
                    $fullPath = Storage::disk('public')->path($att['path']);
                    if (file_exists($fullPath)) {
                        $msg->attach($fullPath, ['as' => $att['name']]);
                    }
                }
            });
            $smtpOk = true;
        } catch (\Exception $e) {
            $smtpError = $e->getMessage();
        }

        if ($invoice) {
            $invoice->update([
                'email_sent' => true,
                'email_sent_at' => now(),
            ]);
        }

        return [
            'sent' => $smtpOk,
            'invoice' => $invoice,
            'email' => $emailRecord,
            'message' => $smtpOk
                ? "Email sent to {$clientEmail} and saved in Mailbox."
                : "Email saved in Mailbox (SMTP warning: {$smtpError}).",
        ];
    }
}
