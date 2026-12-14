<!-- Navbar -->
@php
    $navUser = Auth::user();
    $navRole = $navUser ? ($navUser->role ?? 'user') : 'user';
    $navDashboardRoute = match ($navRole) {
        'admin' => route('admin.dashboard'),
        'agent' => route('agent.dashboard'),
        default => route('user.dashboard'),
    };
    $navCanMailbox = $navUser && $navUser->hasPermission('mailbox');
    $unreadMailCount = 0;
    $recentEmails = collect();
    if ($navUser && $navCanMailbox) {
        try {
            $unreadMailCount = \App\Models\Email::where(function ($q) use ($navUser) {
                $q->where('user_id', $navUser->id)
                  ->orWhere('to_email', $navUser->email)
                  ->orWhereNull('user_id');
            })->where('folder', 'inbox')->where('is_read', false)->count();

            $recentEmails = \App\Models\Email::where(function ($q) use ($navUser) {
                $q->where('user_id', $navUser->id)
                  ->orWhere('to_email', $navUser->email)
                  ->orWhereNull('user_id');
            })->where('folder', 'inbox')->orderBy('created_at', 'desc')->take(4)->get();
        } catch (\Exception $e) {
            // In case table or model not yet migrated
            $unreadMailCount = 0;
            $recentEmails = collect();
        }
    }
@endphp

<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ $navDashboardRoute }}" class="nav-link">Home</a>
        </li>
        @if($navCanMailbox)
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('mailbox.index') }}" class="nav-link">Mailbox</a>
        </li>
        @endif
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Navbar Search (Admin only) -->
        @if($navRole === 'admin')
        <li class="nav-item">
            <a class="nav-link" data-widget="navbar-search" href="#" role="button" title="Search">
                <i class="fas fa-search"></i>
            </a>
            <div class="navbar-search-block">
                <form class="form-inline" action="{{ route('users.index') }}" method="GET">
                    <div class="input-group input-group-sm">
                        <input class="form-control form-control-navbar" type="search" name="search" placeholder="Search users by name, email or phone..." aria-label="Search" value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button class="btn btn-navbar" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>
        @endif

        <!-- Mailbox Dropdown Menu -->
        @if($navCanMailbox)
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" title="Mailbox">
                <i class="far fa-envelope"></i>
                @if($unreadMailCount > 0)
                    <span class="badge badge-danger navbar-badge">{{ $unreadMailCount }}</span>
                @endif
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style="min-width: 320px;">
                <div class="dropdown-header d-flex justify-content-between align-items-center py-2 px-3 bg-light">
                    <span class="font-weight-bold">
                        <i class="fas fa-envelope-open-text mr-1 text-primary"></i> Mailbox 
                        @if($unreadMailCount > 0)
                            <span class="badge badge-danger ml-1">{{ $unreadMailCount }} new</span>
                        @endif
                    </span>
                    <a href="{{ route('mailbox.compose') }}" class="btn btn-xs btn-primary shadow-sm">
                        <i class="fas fa-pen mr-1"></i> Compose
                    </a>
                </div>
                
                <!-- Quick links row -->
                <div class="d-flex justify-content-around py-2 px-2 border-bottom bg-white">
                    <a href="{{ route('mailbox.index', ['folder' => 'inbox']) }}" class="btn btn-sm btn-outline-secondary flex-fill mx-1 py-1 text-xs">
                        <i class="fas fa-inbox text-info mr-1"></i> Inbox
                    </a>
                    <a href="{{ route('mailbox.index', ['folder' => 'sent']) }}" class="btn btn-sm btn-outline-secondary flex-fill mx-1 py-1 text-xs">
                        <i class="fas fa-paper-plane text-success mr-1"></i> Sent
                    </a>
                    <a href="{{ route('mailbox.index', ['folder' => 'draft']) }}" class="btn btn-sm btn-outline-secondary flex-fill mx-1 py-1 text-xs">
                        <i class="fas fa-file-alt text-warning mr-1"></i> Drafts
                    </a>
                </div>

                <div class="dropdown-divider m-0"></div>

                <!-- Recent Emails Preview List -->
                @forelse($recentEmails as $email)
                    <a href="{{ route('mailbox.show', $email->id) }}" class="dropdown-item py-2 px-3 {{ !$email->is_read ? 'font-weight-bold bg-light' : '' }}">
                        <div class="media align-items-center">
                            <div class="user-avatar-sm mr-2 text-center" style="width: 32px; height: 32px; border-radius: 50%; background: #007bff; color: #fff; line-height: 32px; font-size: 13px; font-weight: bold; flex-shrink: 0;">
                                {{ strtoupper(substr($email->from_name ?? $email->from_email ?? 'U', 0, 1)) }}
                            </div>
                            <div class="media-body text-truncate">
                                <h3 class="dropdown-item-title text-sm mb-0 text-truncate">
                                    {{ $email->from_name ?? $email->from_email ?? 'Sender' }}
                                    @if(!$email->is_read)
                                        <span class="float-right text-xs text-primary"><i class="fas fa-circle"></i></span>
                                    @endif
                                </h3>
                                <p class="text-xs text-muted mb-0 text-truncate">{{ $email->subject ?? '(No Subject)' }}</p>
                                <p class="text-xs text-muted mb-0"><i class="far fa-clock mr-1"></i>{{ $email->created_at ? $email->created_at->diffForHumans() : '' }}</p>
                            </div>
                        </div>
                    </a>
                    <div class="dropdown-divider m-0"></div>
                @empty
                    <div class="p-3 text-center text-muted text-sm">
                        <i class="far fa-folder-open mb-1 d-block fa-2x opacity-50"></i>
                        No recent messages in Inbox
                    </div>
                    <div class="dropdown-divider m-0"></div>
                @endforelse

                <a href="{{ route('mailbox.index') }}" class="dropdown-item dropdown-footer text-center font-weight-bold text-primary py-2">
                    <i class="fas fa-envelope-open mr-1"></i> Open Full Mailbox
                </a>
            </div>
        </li>
        @endif

        <!-- Notifications Dropdown Menu -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" title="Notifications">
                <i class="far fa-bell"></i>
                <span class="badge badge-warning navbar-badge">3</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">3 Notifications</span>
                <div class="dropdown-divider"></div>
                <a href="{{ route('tasks.index') }}" class="dropdown-item">
                    <i class="fas fa-tasks mr-2 text-info"></i> New tasks assigned
                    <span class="float-right text-muted text-sm">Just now</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('orders.index') }}" class="dropdown-item">
                    <i class="fas fa-shopping-cart mr-2 text-success"></i> Orders pending review
                    <span class="float-right text-muted text-sm">1 hour</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="{{ route('certificates.index') }}" class="dropdown-item">
                    <i class="fas fa-certificate mr-2 text-warning"></i> Certificates generated
                    <span class="float-right text-muted text-sm">Today</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item dropdown-footer">View All</a>
            </div>
        </li>

        <!-- Audit Logs Quick Link (Admin only) -->
        @if($navRole === 'admin')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('audit-logs.index') }}" role="button" title="Audit Logs & Activity History">
                <i class="fas fa-history text-danger"></i>
            </a>
        </li>
        @endif

        <!-- Theme Switcher (Dark / Light Mode) -->
        <li class="nav-item">
            <a class="nav-link theme-toggle-btn" href="#" id="theme-toggle-btn" role="button" title="Toggle Dark/Light Mode">
                <i class="fas fa-moon" id="theme-toggle-icon"></i>
            </a>
        </li>

        <!-- Fullscreen -->
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="Toggle Fullscreen">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
    </ul>
</nav>
<!-- /.navbar -->
