@extends('admin.admin_dashboard')
@section('title', 'Read Email - ' . $email->subject)

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center" style="padding: 10px 0;">
                <h1 class="m-0" style="font-size: 24px; font-weight: 700; color: #1e293b;">
                    <i class="fas fa-envelope-open text-primary mr-2"></i> Read Email
                </h1>
                <a href="{{ route('mailbox.index', ['folder' => $email->folder]) }}" class="btn btn-secondary shadow-sm" style="border-radius: 8px;">
                    <i class="fas fa-arrow-left mr-1"></i> Back to {{ ucfirst($email->folder) }}
                </a>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif
            <div class="row">
                <!-- Sidebar -->
                <div class="col-md-3">
                    <a href="{{ route('mailbox.compose') }}" class="btn btn-primary btn-block mb-3 shadow-sm" style="border-radius: 8px; font-weight: 600; padding: 10px;">
                        <i class="fas fa-pen mr-2"></i> Compose
                    </a>

                    <div class="card shadow-sm" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-light">
                            <h3 class="card-title font-weight-bold" style="font-size: 15px;"><i class="fas fa-folder mr-1 text-muted"></i> Folders</h3>
                        </div>
                        <div class="card-body p-0">
                            <ul class="nav nav-pills flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'inbox']) }}" class="nav-link {{ $email->folder === 'inbox' ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-inbox mr-2"></i> Inbox
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'sent']) }}" class="nav-link {{ $email->folder === 'sent' ? 'active font-weight-bold' : '' }}">
                                        <i class="far fa-paper-plane mr-2"></i> Sent
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'draft']) }}" class="nav-link {{ $email->folder === 'draft' ? 'active font-weight-bold' : '' }}">
                                        <i class="far fa-file-alt mr-2"></i> Drafts
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'trash']) }}" class="nav-link {{ $email->folder === 'trash' ? 'active font-weight-bold' : '' }}">
                                        <i class="far fa-trash-alt mr-2"></i> Trash
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Email Content -->
                <div class="col-md-9">
                    <div class="card shadow-sm" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-white py-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title font-weight-bold m-0" style="font-size: 18px; color: #1e293b;">
                                    {{ $email->subject }}
                                    @if(!empty($email->label))
                                        <span class="badge badge-info ml-2" style="font-size: 12px;">{{ $email->label }}</span>
                                    @endif
                                </h3>
                                <div>
                                    <form action="{{ route('mailbox.move-to-folder') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $email->id }}">
                                        <input type="hidden" name="folder" value="trash">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Move to Trash">
                                            <i class="far fa-trash-alt"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            <!-- Sender & Recipient Meta -->
                            <div class="mailbox-read-info border-bottom pb-3 mb-4">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 style="font-size: 15px; margin: 0; font-weight: 700; color: #1e293b;">
                                            From: <span style="font-weight: 600; color: #2563eb;">{{ $email->from_name ?: 'System' }}</span>
                                            <small class="text-muted">&lt;{{ $email->from_email ?: 'noreply@peerless.com' }}&gt;</small>
                                        </h5>
                                        <h6 class="text-muted mt-1" style="font-size: 13px; margin-bottom: 0;">
                                            To: {{ $email->to_name ? $email->to_name . ' ' : '' }}&lt;{{ $email->to_email }}&gt;
                                        </h6>
                                        @if(!empty($email->cc_email))
                                            <h6 class="text-muted mt-1" style="font-size: 13px; margin-bottom: 0;">
                                                <i class="fas fa-copy mr-1 text-secondary"></i> CC: &lt;{{ $email->cc_email }}&gt;
                                            </h6>
                                        @endif
                                    </div>
                                    <span class="mailbox-read-time float-right text-muted" style="font-size: 13px;">
                                        <i class="far fa-clock mr-1"></i> {{ $email->created_at ? $email->created_at->format('d M. Y h:i A') : '' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Linked Certificate Box (if attached) -->
                            @if($email->certificate)
                                @if($email->label === 'Certificate Done Without Payment')
                                    <div class="alert alert-warning border shadow-sm p-3 mb-4" style="background:#fffbe6; border-radius:8px; border-left: 4px solid #f59e0b !important;">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                                            <div>
                                                <h6 class="font-weight-bold mb-1" style="color:#b45309;">
                                                    <i class="fas fa-qrcode text-warning mr-1"></i>
                                                    Attached Certificate QR Code: {{ $email->certificate->certificate_number }}
                                                </h6>
                                                <div class="text-muted small">
                                                    Equipment: <strong>{{ $email->certificate->equipment_description }}</strong> &bull;
                                                    Status: <span class="badge badge-warning">Done Without Payment</span> &bull;
                                                    Calibration Date: {{ $email->certificate->certificate_date ? $email->certificate->certificate_date->format('d-M-Y') : 'N/A' }}
                                                </div>
                                            </div>
                                            <div class="mt-2 mt-md-0">
                                                <span class="badge badge-warning p-2" style="font-size:12px;"><i class="fas fa-exclamation-triangle mr-1"></i> QR Code Slip Attached</span>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-light border shadow-sm p-3 mb-4" style="background:#f8fafc; border-radius:8px; border-left: 4px solid #2563eb !important;">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                                            <div>
                                                <h6 class="font-weight-bold mb-1" style="color:#1e3a5f;">
                                                    <i class="fas fa-certificate text-primary mr-1"></i>
                                                    Attached Certificate: {{ $email->certificate->certificate_number }}
                                                </h6>
                                                <div class="text-muted small">
                                                    Equipment: <strong>{{ $email->certificate->equipment_description }}</strong> &bull;
                                                    Calibration Date: {{ $email->certificate->certificate_date ? $email->certificate->certificate_date->format('d-M-Y') : 'N/A' }} &bull;
                                                    Due: {{ $email->certificate->next_calibration_date ? $email->certificate->next_calibration_date->format('d-M-Y') : 'N/A' }}
                                                </div>
                                            </div>
                                            <div class="mt-2 mt-md-0">
                                                <a href="{{ route('certificates.download', $email->certificate->id) }}?inline=1" target="_blank" class="btn btn-sm btn-info mr-1">
                                                    <i class="fas fa-eye"></i> View PDF
                                                </a>
                                                <a href="{{ route('certificates.download', $email->certificate->id) }}" class="btn btn-sm btn-success">
                                                    <i class="fas fa-download"></i> Download PDF
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif

                            <!-- Email Body Content -->
                            <div class="mailbox-read-message" style="font-size: 14.5px; line-height: 1.7; color: #334155; white-space: pre-wrap;">
{!! nl2br(e($email->body)) !!}
                            </div>

                            <!-- Attachments List -->
                            @if(!empty($email->attachments) && count($email->attachments) > 0)
                                <div class="card-footer bg-white mt-4 pt-3 border-top">
                                    <h6 class="font-weight-bold mb-3"><i class="fas fa-paperclip mr-1 text-muted"></i> Attachments ({{ count($email->attachments) }})</h6>
                                    <div class="row">
                                        @foreach($email->attachments as $att)
                                            @php
                                                $attName = $att['name'] ?? 'Document.pdf';
                                                $attUrl = isset($att['path']) ? asset('storage/' . $att['path']) : null;
                                                $isInvoice = !empty($att['is_invoice']);
                                                $isCertificate = !empty($att['is_certificate']);
                                            @endphp
                                            <div class="col-md-6 mb-3">
                                                <div class="d-flex align-items-center justify-content-between p-3" style="border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc;">
                                                    <div class="d-flex align-items-center" style="min-width: 0;">
                                                        <i class="far fa-file-pdf fa-2x text-danger mr-3"></i>
                                                        <div style="min-width: 0;">
                                                            <div class="font-weight-bold text-truncate" style="font-size: 13.5px; color: #1e293b;" title="{{ $attName }}">
                                                                {{ $attName }}
                                                            </div>
                                                            <div>
                                                                @if($isInvoice)
                                                                    <span class="badge badge-warning">Invoice PDF</span>
                                                                @elseif($isCertificate)
                                                                    <span class="badge badge-info">Certificate PDF</span>
                                                                @else
                                                                    <span class="badge badge-secondary">Attachment</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @if($attUrl)
                                                        <div class="ml-2 text-nowrap">
                                                            <a href="{{ $attUrl }}" target="_blank" class="btn btn-xs btn-info mr-1" title="View PDF in browser">
                                                                <i class="fas fa-eye mr-1"></i> View PDF
                                                            </a>
                                                            <a href="{{ $attUrl }}" class="btn btn-xs btn-success" download title="Download PDF">
                                                                <i class="fas fa-download"></i>
                                                            </a>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Footer Actions -->
                        <div class="card-footer bg-light py-3 d-flex justify-content-between">
                            <a href="{{ route('mailbox.compose', ['to' => $email->from_email, 'subject' => 'Re: ' . $email->subject]) }}" class="btn btn-primary">
                                <i class="fas fa-reply mr-1"></i> Reply
                            </a>
                            <a href="{{ route('mailbox.index', ['folder' => $email->folder]) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left mr-1"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
