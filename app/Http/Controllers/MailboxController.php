<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Email;
use App\Models\StandardCertificate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class MailboxController extends Controller
{
    /**
     * Display a listing of emails in the mailbox.
     */
    public function index(Request $request)
    {
        $folder = $request->query('folder', 'inbox');
        $label = $request->query('label');
        $search = $request->query('search');

        $query = Email::query();

        // Filter by user if not admin or filter user-specific inbox
        $user = Auth::user();
        if ($user) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('to_email', $user->email)
                  ->orWhereNull('user_id');
            });
        }

        // Apply folder filter
        if ($folder === 'starred') {
            $query->where('is_starred', true);
        } elseif ($folder === 'all') {
            $query->whereNotIn('folder', ['trash']);
        } elseif (in_array($folder, ['inbox', 'sent', 'draft', 'spam', 'trash'])) {
            $query->where('folder', $folder);
        }

        // Apply label filter
        if (!empty($label)) {
            $query->where('label', $label);
        }

        // Apply search query
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('to_email', 'like', "%{$search}%")
                  ->orWhere('to_name', 'like', "%{$search}%")
                  ->orWhere('from_name', 'like', "%{$search}%")
                  ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $emails = $query->orderBy('created_at', 'desc')->paginate(15);
        $emails->appends($request->only(['folder', 'label', 'search']));

        // Get folder counts
        $baseQuery = Email::query();
        if ($user) {
            $baseQuery->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('to_email', $user->email)
                  ->orWhereNull('user_id');
            });
        }

        $counts = [
            'inbox' => (clone $baseQuery)->where('folder', 'inbox')->where('is_read', false)->count(),
            'sent' => (clone $baseQuery)->where('folder', 'sent')->count(),
            'draft' => (clone $baseQuery)->where('folder', 'draft')->count(),
            'spam' => (clone $baseQuery)->where('folder', 'spam')->count(),
            'trash' => (clone $baseQuery)->where('folder', 'trash')->count(),
            'starred' => (clone $baseQuery)->where('is_starred', true)->count(),
            'all' => (clone $baseQuery)->whereNotIn('folder', ['trash'])->count(),
        ];

        $companies = Company::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        $certificates = StandardCertificate::orderBy('certificate_number', 'desc')->limit(30)->get();

        return view('mailbox.index', compact('emails', 'folder', 'label', 'search', 'counts', 'companies', 'users', 'certificates'));
    }

    /**
     * Build folder counts for the mailbox sidebar.
     */
    private function getFolderCounts($user): array
    {
        $baseQuery = Email::query();
        if ($user) {
            $baseQuery->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('to_email', $user->email)
                  ->orWhereNull('user_id');
            });
        }

        return [
            'inbox' => (clone $baseQuery)->where('folder', 'inbox')->where('is_read', false)->count(),
            'sent' => (clone $baseQuery)->where('folder', 'sent')->count(),
            'draft' => (clone $baseQuery)->where('folder', 'draft')->count(),
            'spam' => (clone $baseQuery)->where('folder', 'spam')->count(),
            'trash' => (clone $baseQuery)->where('folder', 'trash')->count(),
            'starred' => (clone $baseQuery)->where('is_starred', true)->count(),
            'all' => (clone $baseQuery)->whereNotIn('folder', ['trash'])->count(),
        ];
    }

    /**
     * Show compose view.
     */
    public function compose(Request $request)
    {
        $user = Auth::user();
        $counts = $this->getFolderCounts($user);
        $companies = Company::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        $certId = $request->query('certificate_id');
        $today = \Carbon\Carbon::today();

        // Fetch strictly only today's generated certificates (no fallback to previous days if empty)
        $certificatesQuery = StandardCertificate::whereDate('created_at', $today);
        if ($certId) {
            $certificatesQuery->orWhere('id', $certId);
        }

        $certificates = $certificatesQuery->orderBy('id', 'desc')->get();

        $toEmail = $request->query('to');
        $subject = $request->query('subject');

        // Fetch all generated certificates for attachments dropdown
        $allCertificates = StandardCertificate::orderBy('id', 'desc')->get();

        return view('mailbox.compose', compact('companies', 'users', 'certificates', 'allCertificates', 'toEmail', 'subject', 'certId', 'counts'));
    }

    /**
     * Display a single email.
     */
    public function show($id)
    {
        $user = Auth::user();
        $email = Email::with(['company', 'certificate', 'user'])->findOrFail($id);

        $baseQuery = Email::query();
        if ($user && $user->role !== 'admin') {
            $baseQuery->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('to_email', $user->email);
            });
        }

        $counts = [
            'inbox' => (clone $baseQuery)->where('folder', 'inbox')->where('is_read', false)->count(),
            'sent' => (clone $baseQuery)->where('folder', 'sent')->count(),
            'draft' => (clone $baseQuery)->where('folder', 'draft')->count(),
            'spam' => (clone $baseQuery)->where('folder', 'spam')->count(),
            'trash' => (clone $baseQuery)->where('folder', 'trash')->count(),
            'starred' => (clone $baseQuery)->where('is_starred', true)->count(),
            'all' => (clone $baseQuery)->whereNotIn('folder', ['trash'])->count(),
        ];

        return view('mailbox.show', compact('email', 'counts'));
    }

    /**
     * Send an email.
     */
    public function send(Request $request)
    {
        $request->validate([
            'to_email' => 'required|string',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $user = Auth::user();
        $attachments = [];

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('email_attachments', 'public');
                $attachments[] = [
                    'path' => $path,
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                ];
            }
        }

        // Check if certificate(s) are attached
        $certIds = array_merge(
            (array) $request->input('certificate_ids', []),
            (array) $request->input('attachment_cert_ids', [])
        );
        if (empty($certIds) && $request->input('certificate_id')) {
            $certIds = [$request->input('certificate_id')];
        }
        $certIds = array_unique(array_filter($certIds));

        $certificates = !empty($certIds) ? StandardCertificate::whereIn('id', $certIds)->get() : collect();
        $label = $request->input('label', 'Work');
        $isWithoutPayment = ($label === 'Certificate Done Without Payment');

        foreach ($certificates as $cert) {
            if ($isWithoutPayment) {
                // When Certificate Done Without Payment is selected, attach ONLY the QR code document (not full PDF)
                $cDate = $cert->certificate_date ? \Carbon\Carbon::parse($cert->certificate_date)->format('d-M-Y') : '--';
                $dDate = $cert->next_calibration_date ? \Carbon\Carbon::parse($cert->next_calibration_date)->format('d-M-Y') : '--';
                $customerName = $cert->customer_name ?? ($cert->company->name ?? '--');
                $qrText = "Certificate No: " . ($cert->certificate_number ?? '--') . "\nCompany: " . $customerName . "\nEquipment: " . ($cert->equipment_description ?? '--') . "\nDate of Calibration: " . $cDate . "\nRecom. Due Date: " . $dDate;

                $qrCodeBase64 = base64_encode(\SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(180)->generate($qrText));

                $pdfData = [
                    'certificate' => $cert,
                    'qrCodeBase64' => $qrCodeBase64,
                    'cDate' => $cDate,
                    'dDate' => $dDate,
                    'qrText' => $qrText,
                ];

                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('certificates.qr_code_pdf', $pdfData);
                $qrFileName = 'qr_code_certificate_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $cert->certificate_number ?? $cert->id) . '.pdf';
                $relativePath = 'email_attachments/' . $qrFileName;

                Storage::disk('public')->put($relativePath, $pdf->output());

                $attachments[] = [
                    'path' => $relativePath,
                    'name' => $qrFileName,
                    'is_certificate' => false,
                    'is_qr_code' => true,
                ];
            } else {
                if ($cert->pdf_path) {
                    $attachments[] = [
                        'path' => $cert->pdf_path,
                        'name' => $cert->original_filename ?? ('certificate_' . $cert->certificate_number . '.pdf'),
                        'is_certificate' => true,
                    ];
                }
            }
        }

        $fromEmail = $user ? $user->email : config('mail.from.address', 'noreply@peerless.com');
        $fromName = $user ? $user->name : config('mail.from.name', 'Peerless Calibration Services');

        // Parse multiple recipient emails (split by comma, semicolon, or whitespace)
        $toEmails = array_values(array_filter(array_map('trim', preg_split('/[,;\s]+/', $request->to_email)), function($e) {
            return filter_var($e, FILTER_VALIDATE_EMAIL);
        }));

        if (empty($toEmails)) {
            $toEmails = [$request->to_email];
        }

        // Parse CC emails
        $ccEmails = [];
        if ($request->filled('cc_email')) {
            $ccEmails = array_values(array_filter(array_map('trim', preg_split('/[,;\s]+/', $request->cc_email)), function($e) {
                return filter_var($e, FILTER_VALIDATE_EMAIL);
            }));
        }

        $toEmailString = implode(', ', $toEmails);
        $ccEmailString = implode(', ', $ccEmails);

        // Create Sent record
        $emailRecord = Email::create([
            'user_id' => $user ? $user->id : null,
            'company_id' => $request->input('company_id'),
            'certificate_id' => !empty($certIds) ? $certIds[0] : null,
            'to_email' => $toEmailString,
            'cc_email' => $ccEmailString ?: null,
            'to_name' => $request->to_name ?: $toEmailString,
            'from_email' => $fromEmail,
            'from_name' => $fromName,
            'subject' => $request->subject,
            'body' => $request->body,
            'folder' => 'sent',
            'label' => $request->input('label', 'Work'),
            'is_read' => true,
            'attachments' => !empty($attachments) ? $attachments : null,
        ]);

        // Attempt sending via Laravel Mailer to all recipients and CCs with all attached PDFs
        try {
            Mail::raw($request->body, function ($msg) use ($toEmails, $ccEmails, $request, $fromEmail, $fromName, $attachments) {
                $msg->to($toEmails)
                    ->from($fromEmail, $fromName)
                    ->subject($request->subject);

                if (!empty($ccEmails)) {
                    $msg->cc($ccEmails);
                }

                foreach ($attachments as $att) {
                    $fullPath = Storage::disk('public')->path($att['path']);
                    if (file_exists($fullPath)) {
                        $msg->attach($fullPath, ['as' => $att['name']]);
                    }
                }
            });
        } catch (\Exception $e) {
            return redirect()->route('mailbox.index', ['folder' => 'sent'])
                ->with('error', 'Email saved to Sent folder, but SMTP delivery failed: ' . $e->getMessage());
        }

        return redirect()->route('mailbox.index', ['folder' => 'sent'])
            ->with('success', 'Email sent successfully to ' . $toEmailString . ($ccEmailString ? " (CC: {$ccEmailString})" : "") . '!');
    }

    /**
     * Save message as draft.
     */
    public function saveDraft(Request $request)
    {
        $user = Auth::user();

        $draft = Email::create([
            'user_id' => $user ? $user->id : null,
            'company_id' => $request->input('company_id'),
            'certificate_id' => $request->input('certificate_id'),
            'to_email' => $request->input('to_email', ''),
            'to_name' => $request->input('to_name', ''),
            'from_email' => $user ? $user->email : 'user@peerless.com',
            'from_name' => $user ? $user->name : 'User',
            'subject' => $request->input('subject', '(No Subject)'),
            'body' => $request->input('body', ''),
            'folder' => 'draft',
            'label' => $request->input('label', 'Work'),
            'is_read' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Draft saved successfully!',
            'draft_id' => $draft->id,
        ]);
    }

    /**
     * Toggle Star on an email.
     */
    public function toggleStar($id)
    {
        $email = Email::findOrFail($id);
        $email->update(['is_starred' => !$email->is_starred]);

        return response()->json([
            'success' => true,
            'is_starred' => $email->is_starred,
        ]);
    }

    /**
     * Move email(s) to a folder (e.g. trash, spam, inbox).
     */
    public function moveToFolder(Request $request)
    {
        $ids = $request->input('ids', []);
        if (is_numeric($request->input('id'))) {
            $ids[] = $request->input('id');
        }

        $folder = $request->input('folder', 'trash');

        if (!empty($ids) && in_array($folder, ['inbox', 'sent', 'draft', 'spam', 'trash'])) {
            Email::whereIn('id', $ids)->update(['folder' => $folder]);
        }

        return redirect()->back()->with('success', 'Email(s) moved to ' . ucfirst($folder) . ' successfully!');
    }

    /**
     * Assign / update label on email.
     */
    public function setLabel(Request $request, $id)
    {
        $email = Email::findOrFail($id);
        $label = $request->input('label');
        $email->update(['label' => $label]);

        return response()->json([
            'success' => true,
            'label' => $email->label,
        ]);
    }

    /**
     * Delete email permanently.
     */
    public function destroy($id)
    {
        $email = Email::findOrFail($id);
        $email->delete();

        return redirect()->route('mailbox.index', ['folder' => 'trash'])
            ->with('success', 'Email deleted permanently.');
    }
}
