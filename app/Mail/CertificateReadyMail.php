<?php

namespace App\Mail;

use App\Models\Company;
use App\Models\StandardCertificate;
use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CertificateReadyMail extends Mailable
{
    use Queueable, SerializesModels;

    public $certificate;
    public $company;
    public $task;
    public $downloadUrl;
    public $customMessage;

    /**
     * Create a new message instance.
     */
    public function __construct(StandardCertificate $certificate, ?Company $company = null, ?Task $task = null, ?string $customMessage = null)
    {
        $this->certificate = $certificate;
        $this->company = $company ?: $certificate->company;
        $this->task = $task;
        $this->downloadUrl = route('certificates.download', $certificate->id);
        $this->customMessage = $customMessage;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Calibration Certificate Ready - ' . ($this->certificate->certificate_number ?? 'Certificate'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.certificate_ready',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
