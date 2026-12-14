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
                <div class="col-md-3">
                    <a href="{{ route('mailbox.compose') }}" class="btn btn-primary btn-block mb-3 shadow-sm" style="border-radius: 8px; font-weight: 600; padding: 12px;">
                        <i class="fas fa-pen mr-2"></i> Compose
                    </a>

                    <!-- Folders Card -->
                    <div class="card shadow-sm" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-light">
                            <h3 class="card-title font-weight-bold" style="font-size: 15px;"><i class="fas fa-folder mr-1 text-muted"></i> Folders</h3>
                        </div>
                        <div class="card-body p-0">
                            <ul class="nav nav-pills flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'inbox']) }}" class="nav-link {{ ($folder ?? 'inbox') === 'inbox' && empty($label) ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-inbox mr-2"></i> Inbox
                                        @if(($counts['inbox'] ?? 0) > 0)
                                            <span class="badge badge-primary float-right">{{ $counts['inbox'] }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'sent']) }}" class="nav-link {{ ($folder ?? '') === 'sent' && empty($label) ? 'active font-weight-bold' : '' }}">
                                        <i class="far fa-paper-plane mr-2"></i> Sent
                                        @if(($counts['sent'] ?? 0) > 0)
                                            <span class="badge badge-secondary float-right">{{ $counts['sent'] }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'draft']) }}" class="nav-link {{ ($folder ?? '') === 'draft' && empty($label) ? 'active font-weight-bold' : '' }}">
                                        <i class="far fa-file-alt mr-2"></i> Drafts
                                        @if(($counts['draft'] ?? 0) > 0)
                                            <span class="badge badge-warning float-right">{{ $counts['draft'] }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'starred']) }}" class="nav-link {{ ($folder ?? '') === 'starred' && empty($label) ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-star text-warning mr-2"></i> Starred
                                        @if(($counts['starred'] ?? 0) > 0)
                                            <span class="badge badge-warning float-right">{{ $counts['starred'] }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'spam']) }}" class="nav-link {{ ($folder ?? '') === 'spam' && empty($label) ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-exclamation-triangle text-danger mr-2"></i> Spam
                                        @if(($counts['spam'] ?? 0) > 0)
                                            <span class="badge badge-danger float-right">{{ $counts['spam'] }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'trash']) }}" class="nav-link {{ ($folder ?? '') === 'trash' && empty($label) ? 'active font-weight-bold' : '' }}">
                                        <i class="far fa-trash-alt mr-2"></i> Trash
                                        @if(($counts['trash'] ?? 0) > 0)
                                            <span class="badge badge-danger float-right">{{ $counts['trash'] }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['folder' => 'all']) }}" class="nav-link {{ ($folder ?? '') === 'all' && empty($label) ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-mail-bulk mr-2"></i> All Email
                                        <span class="badge badge-info float-right">{{ $counts['all'] ?? 0 }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Labels Card -->
                    <div class="card shadow-sm mt-3" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                        <div class="card-header bg-light">
                            <h3 class="card-title font-weight-bold" style="font-size: 15px;"><i class="fas fa-tag mr-1 text-muted"></i> Labels</h3>
                        </div>
                        <div class="card-body p-0">
                            <ul class="nav nav-pills flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['label' => 'Certificate']) }}" class="nav-link {{ ($label ?? '') === 'Certificate' ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-circle text-primary mr-2" style="font-size: 10px;"></i> Certificate
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['label' => 'Client']) }}" class="nav-link {{ ($label ?? '') === 'Client' ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-circle text-success mr-2" style="font-size: 10px;"></i> Client
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['label' => 'Work']) }}" class="nav-link {{ ($label ?? '') === 'Work' ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-circle text-info mr-2" style="font-size: 10px;"></i> Work
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['label' => 'Important']) }}" class="nav-link {{ ($label ?? '') === 'Important' ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-circle text-warning mr-2" style="font-size: 10px;"></i> Important
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['label' => 'Personal']) }}" class="nav-link {{ ($label ?? '') === 'Personal' ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-circle text-danger mr-2" style="font-size: 10px;"></i> Personal
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['label' => 'Order Created']) }}" class="nav-link {{ ($label ?? '') === 'Order Created' ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-circle text-primary mr-2" style="font-size: 10px;"></i> Order Created
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['label' => 'Certificate Done Without Payment']) }}" class="nav-link {{ ($label ?? '') === 'Certificate Done Without Payment' ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-circle text-warning mr-2" style="font-size: 10px;"></i> Certificate Done Without Payment
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('mailbox.index', ['label' => 'Certificate and Payment All Done']) }}" class="nav-link {{ ($label ?? '') === 'Certificate and Payment All Done' ? 'active font-weight-bold' : '' }}">
                                        <i class="fas fa-circle text-success mr-2" style="font-size: 10px;"></i> Certificate and Payment All Done
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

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
                                            <i class="fas fa-search mr-1"></i> Search
                                        </button>
                                        @if(!empty($search))
                                            <a href="{{ route('mailbox.index', ['folder' => $folder, 'label' => $label]) }}" class="btn btn-secondary">
                                                <i class="fas fa-times"></i> Clear
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Email Rows -->
                        <div class="card-body p-0">
                            <div class="table-responsive mailbox-messages">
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
                                                            $color = $labelColors[$email->label] ?? 'secondary';
                                                        @endphp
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
                        </div>

                        <!-- Pagination Footer -->
                        @if($emails->hasPages())
                            <div class="card-footer bg-white border-top">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted small">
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
