@extends('admin.admin_dashboard')
@section('title', 'Mailbox - ' . ucfirst($folder ?? 'Inbox'))

@section('admin')
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center" style="padding: 10px 0;">
                <h1 class="m-0" style="font-size: 24px; font-weight: 700; color: #1e293b;">
                    <i class="fas fa-envelope text-primary mr-2"></i> Mailbox: {{ ucfirst($folder ?? 'Inbox') }}
                    @if(!empty($label))
                        <span class="badge badge-info ml-2">{{ $label }}</span>
                    @endif
                </h1>
                <a href="{{ route('mailbox.compose') }}" class="btn btn-primary btn-lg shadow-sm" style="border-radius: 8px; font-weight: 600;">
                    <i class="fas fa-edit mr-1"></i> Compose Email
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
                <!-- Mailbox Sidebar -->
                @include('mailbox.partials.sidebar', [
                    'activeFolder' => $folder ?? 'inbox',
                    'activeLabel' => $label ?? null,
                    'counts' => $counts ?? [],
                    'isCompose' => false,
                ])

                <!-- Email List Table -->
                <div class="col-md-9">
                    <div class="card shadow-sm" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                        <!-- Search and Controls Header -->
                        <div class="card-header bg-white p-3">
                            <form action="{{ route('mailbox.index') }}" method="GET">
                                <input type="hidden" name="folder" value="{{ $folder }}">
                                @if(!empty($label))
                                    <input type="hidden" name="label" value="{{ $label }}">
                                @endif
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control form-control-md" placeholder="Search emails by subject, recipient, body..." value="{{ $search }}">
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search mr-1"></i> <span class="d-none d-sm-inline">Search</span>
                                        </button>
                                        @if(!empty($search))
                                            <a href="{{ route('mailbox.index', ['folder' => $folder, 'label' => $label]) }}" class="btn btn-secondary">
                                                <i class="fas fa-times"></i> <span class="d-none d-sm-inline">Clear</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Email Rows -->
                        <div class="card-body p-0">
                            @php
                                $labelColors = [
                                    'Certificate' => 'primary',
                                    'Client' => 'success',
                                    'Work' => 'info',
                                    'Important' => 'warning',
                                    'Personal' => 'danger',
                                    'Order Created' => 'primary',
                                    'Certificate Done Without Payment' => 'warning',
                                    'Certificate and Payment All Done' => 'success',
                                ];
                            @endphp

                            <!-- Desktop Table View -->
                            <div class="table-responsive mailbox-messages d-none d-md-block">
                                <table class="table table-hover table-striped mb-0">
                                    <tbody>
                                    @forelse($emails as $email)
                                        <tr class="{{ !$email->is_read ? 'font-weight-bold' : '' }}" style="cursor: pointer;" onclick="window.location='{{ route('mailbox.show', $email->id) }}'">
                                            <td style="width: 40px; text-align: center;" onclick="event.stopPropagation();">
                                                <button class="btn btn-link btn-sm p-0 star-toggle-btn" data-id="{{ $email->id }}">
                                                    <i class="{{ $email->is_starred ? 'fas text-warning' : 'far text-muted' }} fa-star"></i>
                                                </button>
                                            </td>
                                            <td class="mailbox-name" style="width: 22%;">
                                                <a href="{{ route('mailbox.show', $email->id) }}" style="color: inherit; text-decoration: none;">
                                                    {{ $email->folder === 'sent' ? 'To: ' . ($email->to_name ?: $email->to_email) : ($email->from_name ?: $email->from_email) }}
                                                </a>
                                            </td>
                                            <td class="mailbox-subject">
                                                <a href="{{ route('mailbox.show', $email->id) }}" style="color: inherit; text-decoration: none;">
                                                    @if(!empty($email->label))
                                                        @php $color = $labelColors[$email->label] ?? 'secondary'; @endphp
                                                        <span class="badge badge-{{ $color }} mr-1">{{ $email->label }}</span>
                                                    @endif
                                                    <strong>{{ $email->subject }}</strong> - <span class="text-muted">{{ Str::limit(strip_tags($email->body), 50) }}</span>
                                                </a>
                                            </td>
                                            <td class="mailbox-attachment" style="width: 40px; text-align: center;">
                                                @if(!empty($email->attachments) && count($email->attachments) > 0)
                                                    <i class="fas fa-paperclip text-muted" title="{{ count($email->attachments) }} Attachment(s)"></i>
                                                @endif
                                            </td>
                                            <td class="mailbox-date text-right pr-3" style="width: 15%; color: #64748b; font-size: 13px;">
                                                {{ $email->created_at ? $email->created_at->diffForHumans(null, true) : '' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="fas fa-inbox fa-3x mb-3 text-muted" style="opacity: 0.5;"></i>
                                                <p class="mb-0">No emails found in <strong>{{ ucfirst($folder) }}</strong>.</p>
                                                <a href="{{ route('mailbox.compose') }}" class="btn btn-sm btn-outline-primary mt-3">
                                                    <i class="fas fa-pen mr-1"></i> Compose New Message
                                                </a>
                                            </td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Mobile Card List View -->
                            <div class="d-md-none mailbox-mobile-list">
                                @forelse($emails as $email)
                                    @php $color = !empty($email->label) ? ($labelColors[$email->label] ?? 'secondary') : null; @endphp
                                    <div class="mailbox-mobile-item {{ !$email->is_read ? 'unread' : '' }}" onclick="window.location='{{ route('mailbox.show', $email->id) }}'">
                                        <div class="d-flex align-items-start">
                                            <button type="button" class="btn btn-link btn-sm p-0 mr-2 mt-1 star-toggle-btn" data-id="{{ $email->id }}" onclick="event.stopPropagation();">
                                                <i class="{{ $email->is_starred ? 'fas text-warning' : 'far text-muted' }} fa-star"></i>
                                            </button>
                                            <div class="flex-grow-1" style="min-width: 0;">
                                                <div class="d-flex justify-content-between align-items-baseline">
                                                    <div class="text-truncate font-weight-bold text-dark" style="font-size: 14px;">
                                                        {{ $email->folder === 'sent' ? 'To: ' . ($email->to_name ?: $email->to_email) : ($email->from_name ?: $email->from_email) }}
                                                    </div>
                                                    <small class="text-muted text-nowrap ml-2" style="font-size: 11.5px;">
                                                        @if(!empty($email->attachments) && count($email->attachments) > 0)
                                                            <i class="fas fa-paperclip mr-1"></i>
                                                        @endif
                                                        {{ $email->created_at ? $email->created_at->diffForHumans(null, true) : '' }}
                                                    </small>
                                                </div>
                                                <div class="mt-1" style="font-size: 13.5px; color: #1e293b;">
                                                    <strong>{{ $email->subject }}</strong>
                                                </div>
                                                <div class="text-muted text-truncate mt-1" style="font-size: 12.5px;">
                                                    {{ Str::limit(strip_tags($email->body), 80) }}
                                                </div>
                                                @if(!empty($email->label))
                                                    <div class="mt-2">
                                                        <span class="badge badge-{{ $color }}">{{ $email->label }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-5 px-3 text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 text-muted" style="opacity: 0.5;"></i>
                                        <p class="mb-0">No emails found in <strong>{{ ucfirst($folder) }}</strong>.</p>
                                        <a href="{{ route('mailbox.compose') }}" class="btn btn-sm btn-outline-primary mt-3">
                                            <i class="fas fa-pen mr-1"></i> Compose New Message
                                        </a>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Pagination Footer -->
                        @if($emails->hasPages())
                            <div class="card-footer bg-white border-top">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <div class="text-muted small mb-2 mb-md-0">
                                        Showing {{ $emails->firstItem() }} to {{ $emails->lastItem() }} of {{ $emails->total() }} emails
                                    </div>
                                    <div>
                                        {{ $emails->links() }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        $(document).on('click', '.star-toggle-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();
            let btn = $(this);
            let emailId = btn.data('id');
            let icon = btn.find('i');

            $.ajax({
                url: `/mailbox/${emailId}/toggle-star`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    if (res.success) {
                        if (res.is_starred) {
                            icon.removeClass('far text-muted').addClass('fas text-warning');
                        } else {
                            icon.removeClass('fas text-warning').addClass('far text-muted');
                        }
                    }
                }
            });
        });
    </script>
@endsection
