@php
    $activeFolder = $activeFolder ?? ($folder ?? null);
    $activeLabel = $activeLabel ?? ($label ?? null);
    $counts = $counts ?? [];
    $isCompose = $isCompose ?? false;
    $currentSelectionText = !empty($activeLabel)
        ? $activeLabel
        : ($isCompose ? 'Compose' : ucfirst($activeFolder ?? 'Inbox'));
@endphp

<div class="col-md-3 mailbox-sidebar-col">
    <!-- Mobile Gmail-style Compact Bar (3-dot menu trigger for Folders & Labels) -->
    <div class="d-md-none mailbox-mobile-bar mb-3">
        <button type="button" class="btn btn-white border shadow-sm mailbox-drawer-toggle" id="openMailboxDrawerBtn" aria-label="Open Folders and Labels">
            <i class="fas fa-ellipsis-v mr-2 text-primary"></i>
            <span class="font-weight-bold text-dark">Folders &amp; Labels</span>
            <span class="badge badge-light border text-muted ml-2">{{ $currentSelectionText }}</span>
        </button>
    </div>

    <!-- Mobile Backdrop -->
    <div class="mailbox-drawer-backdrop d-md-none" id="mailboxDrawerBackdrop"></div>

    <!-- Sidebar Content (Normal sidebar on Desktop, Gmail-style slide drawer on Mobile) -->
    <div class="mailbox-drawer-panel" id="mailboxDrawerPanel">
        <!-- Mobile Drawer Header -->
        <div class="d-md-none mailbox-drawer-header">
            <div class="font-weight-bold text-dark" style="font-size: 16px;">
                <i class="fas fa-envelope text-primary mr-2"></i> Mailbox
            </div>
            <button type="button" class="btn btn-sm btn-light rounded-circle mailbox-drawer-close" id="closeMailboxDrawerBtn" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="mailbox-drawer-body">
            @if($isCompose)
                <a href="{{ route('mailbox.index') }}" class="btn btn-outline-primary btn-block mb-3 shadow-sm" style="border-radius: 8px; font-weight: 600; padding: 10px;">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Inbox
                </a>
            @else
                <a href="{{ route('mailbox.compose') }}" class="btn btn-primary btn-block mb-3 shadow-sm" style="border-radius: 8px; font-weight: 600; padding: 11px;">
                    <i class="fas fa-pen mr-2"></i> Compose
                </a>
            @endif

            <!-- Folders Card -->
            <div class="card shadow-sm mailbox-sidebar-card" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                <div class="card-header bg-light py-2 px-3">
                    <h3 class="card-title font-weight-bold mb-0" style="font-size: 14.5px;">
                        <i class="fas fa-folder mr-1 text-muted"></i> Folders
                    </h3>
                </div>
                <div class="card-body p-0">
                    <ul class="nav nav-pills flex-column mailbox-nav-list">
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['folder' => 'inbox']) }}" class="nav-link {{ $activeFolder === 'inbox' && empty($activeLabel) ? 'active font-weight-bold' : '' }}">
                                <span class="mailbox-nav-text"><i class="fas fa-inbox mr-2"></i> Inbox</span>
                                @if(($counts['inbox'] ?? 0) > 0)
                                    <span class="badge badge-primary float-right">{{ $counts['inbox'] }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['folder' => 'sent']) }}" class="nav-link {{ $activeFolder === 'sent' && empty($activeLabel) ? 'active font-weight-bold' : '' }}">
                                <span class="mailbox-nav-text"><i class="far fa-paper-plane mr-2"></i> Sent</span>
                                @if(($counts['sent'] ?? 0) > 0)
                                    <span class="badge badge-secondary float-right">{{ $counts['sent'] }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['folder' => 'draft']) }}" class="nav-link {{ $activeFolder === 'draft' && empty($activeLabel) ? 'active font-weight-bold' : '' }}">
                                <span class="mailbox-nav-text"><i class="far fa-file-alt mr-2"></i> Drafts</span>
                                @if(($counts['draft'] ?? 0) > 0)
                                    <span class="badge badge-warning float-right">{{ $counts['draft'] }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['folder' => 'starred']) }}" class="nav-link {{ $activeFolder === 'starred' && empty($activeLabel) ? 'active font-weight-bold' : '' }}">
                                <span class="mailbox-nav-text"><i class="fas fa-star text-warning mr-2"></i> Starred</span>
                                @if(($counts['starred'] ?? 0) > 0)
                                    <span class="badge badge-warning float-right">{{ $counts['starred'] }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['folder' => 'spam']) }}" class="nav-link {{ $activeFolder === 'spam' && empty($activeLabel) ? 'active font-weight-bold' : '' }}">
                                <span class="mailbox-nav-text"><i class="fas fa-exclamation-triangle text-danger mr-2"></i> Spam</span>
                                @if(($counts['spam'] ?? 0) > 0)
                                    <span class="badge badge-danger float-right">{{ $counts['spam'] }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['folder' => 'trash']) }}" class="nav-link {{ $activeFolder === 'trash' && empty($activeLabel) ? 'active font-weight-bold' : '' }}">
                                <span class="mailbox-nav-text"><i class="far fa-trash-alt mr-2"></i> Trash</span>
                                @if(($counts['trash'] ?? 0) > 0)
                                    <span class="badge badge-danger float-right">{{ $counts['trash'] }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['folder' => 'all']) }}" class="nav-link {{ $activeFolder === 'all' && empty($activeLabel) ? 'active font-weight-bold' : '' }}">
                                <span class="mailbox-nav-text"><i class="fas fa-mail-bulk mr-2"></i> All Email</span>
                                @if(isset($counts['all']))
                                    <span class="badge badge-info float-right">{{ $counts['all'] }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Labels Card -->
            <div class="card shadow-sm mt-3 mailbox-sidebar-card" style="border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0;">
                <div class="card-header bg-light py-2 px-3">
                    <h3 class="card-title font-weight-bold mb-0" style="font-size: 14.5px;">
                        <i class="fas fa-tag mr-1 text-muted"></i> Labels
                    </h3>
                </div>
                <div class="card-body p-0">
                    <ul class="nav nav-pills flex-column mailbox-nav-list mailbox-label-list">
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['label' => 'Certificate']) }}" class="nav-link {{ $activeLabel === 'Certificate' ? 'active font-weight-bold' : '' }}">
                                <i class="fas fa-circle text-primary mr-2" style="font-size: 10px;"></i> Certificate
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['label' => 'Client']) }}" class="nav-link {{ $activeLabel === 'Client' ? 'active font-weight-bold' : '' }}">
                                <i class="fas fa-circle text-success mr-2" style="font-size: 10px;"></i> Client
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['label' => 'Work']) }}" class="nav-link {{ $activeLabel === 'Work' ? 'active font-weight-bold' : '' }}">
                                <i class="fas fa-circle text-info mr-2" style="font-size: 10px;"></i> Work
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['label' => 'Important']) }}" class="nav-link {{ $activeLabel === 'Important' ? 'active font-weight-bold' : '' }}">
                                <i class="fas fa-circle text-warning mr-2" style="font-size: 10px;"></i> Important
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['label' => 'Personal']) }}" class="nav-link {{ $activeLabel === 'Personal' ? 'active font-weight-bold' : '' }}">
                                <i class="fas fa-circle text-danger mr-2" style="font-size: 10px;"></i> Personal
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['label' => 'Order Created']) }}" class="nav-link {{ $activeLabel === 'Order Created' ? 'active font-weight-bold' : '' }}">
                                <i class="fas fa-circle text-primary mr-2" style="font-size: 10px;"></i> Order Created
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['label' => 'Certificate Done Without Payment']) }}" class="nav-link {{ $activeLabel === 'Certificate Done Without Payment' ? 'active font-weight-bold' : '' }}">
                                <i class="fas fa-circle text-warning mr-2" style="font-size: 10px;"></i> Certificate Done Without Payment
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mailbox.index', ['label' => 'Certificate and Payment All Done']) }}" class="nav-link {{ $activeLabel === 'Certificate and Payment All Done' ? 'active font-weight-bold' : '' }}">
                                <i class="fas fa-circle text-success mr-2" style="font-size: 10px;"></i> Certificate and Payment All Done
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        function bindMailboxDrawer() {
            var openBtn = document.getElementById('openMailboxDrawerBtn');
            var closeBtn = document.getElementById('closeMailboxDrawerBtn');
            var backdrop = document.getElementById('mailboxDrawerBackdrop');
            var panel = document.getElementById('mailboxDrawerPanel');
            if (!openBtn || !panel || !backdrop) return;

            function openDrawer() {
                panel.classList.add('open');
                backdrop.classList.add('open');
                document.body.style.overflow = 'hidden';
            }

            function closeDrawer() {
                panel.classList.remove('open');
                backdrop.classList.remove('open');
                document.body.style.overflow = '';
            }

            openBtn.addEventListener('click', openDrawer);
            if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
            backdrop.addEventListener('click', closeDrawer);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && panel.classList.contains('open')) {
                    closeDrawer();
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bindMailboxDrawer);
        } else {
            bindMailboxDrawer();
        }
    })();
</script>
