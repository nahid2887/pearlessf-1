@php
    $user = Auth::user();
    $role = $user ? ($user->role ?? 'user') : 'user';
    $dashboardRoute = match ($role) {
        'admin' => route('admin.dashboard'),
        'agent' => route('agent.dashboard'),
        default => route('user.dashboard'),
    };
    $isDashboardActive = request()->routeIs('admin.dashboard') || request()->routeIs('agent.dashboard') || request()->routeIs('user.dashboard') || request()->routeIs('dashboard');
    $roleLabel = ucfirst($role);
    $roleBadgeClass = match ($role) {
        'admin' => 'badge-danger',
        'agent' => 'badge-warning',
        default => 'badge-info',
    };
    $canCompanies = $user && $user->hasPermission('companies');
    $canOrders = $user && $user->hasPermission('orders');
    $canTasks = $user && $user->hasPermission('tasks');
    $canMachine = $user && $user->hasPermission('machine');
    $canStandards = $user && $user->hasPermission('standards');
    $canCertificates = $user && $user->hasPermission('certificates');
@endphp

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ $dashboardRoute }}" class="brand-link">
        <div class="brand-logo-circle">
            <img src="{{asset('assets')}}/dist/img/favicon.png" alt="Peerless Logo">
        </div>
        <span class="brand-text font-weight-light">Peerless</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                @php
                    $userPhoto = $user && $user->photo ? asset('storage/' . $user->photo) : null;
                    $firstLetter = $user ? strtoupper(substr($user->name, 0, 1)) : 'U';
                @endphp

                @if($userPhoto && file_exists(public_path(str_replace('/storage', '', parse_url($userPhoto, PHP_URL_PATH)))))
                    <img src="{{ $userPhoto }}" class="img-circle elevation-2" alt="User Image">
                @else
                    <div class="user-avatar-circle">
                        {{ $firstLetter }}
                    </div>
                @endif
            </div>
            <div class="info">
                <a href="{{ route('profile.view') }}" class="d-block">{{ $user->name ?? 'Guest' }}</a>
                <span class="badge {{ $roleBadgeClass }}" style="font-size: 10px;">{{ $roleLabel }}</span>
            </div>
        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ $dashboardRoute }}" class="nav-link {{ $isDashboardActive ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>{{ $roleLabel }} Dashboard</p>
                    </a>
                </li>

                <!-- Users - Admin Only -->
                @if($role === 'admin')
                    <li class="nav-item has-treeview {{ request()->routeIs('users.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="nav-icon far fa-user"></i>
                            <p>
                                Users
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('users.create') }}" class="nav-link {{ request()->routeIs('users.create') ? 'active' : '' }}">
                                    <i class="fa-solid fa-circle-plus"></i>
                                    <p>Add User</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}">
                                    <i class="fa-solid fa-list-check"></i>
                                    <p>Manage User</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                <!-- Company -->
                @if($canCompanies)
                    <li class="nav-item has-treeview {{ request()->routeIs('companies.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-building"></i>
                            <p>
                                Company
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @if($role === 'admin')
                                <li class="nav-item">
                                    <a href="{{ route('companies.create') }}" class="nav-link {{ request()->routeIs('companies.create') ? 'active' : '' }}">
                                        <i class="fa-solid fa-circle-plus"></i>
                                        <p>Add Company</p>
                                    </a>
                                </li>
                            @endif
                            <li class="nav-item">
                                <a href="{{ route('companies.index') }}" class="nav-link {{ request()->routeIs('companies.index') ? 'active' : '' }}">
                                    <i class="fa-solid fa-list-check"></i>
                                    <p>Manage Company</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                <!-- Order -->
                @if($canOrders)
                    <li class="nav-item has-treeview {{ request()->routeIs('orders.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-list"></i>
                            <p>
                                Order
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @if($role === 'admin')
                                <li class="nav-item">
                                    <a href="{{ route('orders.create') }}" class="nav-link {{ request()->routeIs('orders.create') ? 'active' : '' }}">
                                        <i class="fa-solid fa-circle-plus"></i>
                                        <p>Add Order</p>
                                    </a>
                                </li>
                            @endif
                            <li class="nav-item">
                                <a href="{{ route('orders.index') }}" class="nav-link {{ request()->routeIs('orders.index') ? 'active' : '' }}">
                                    <i class="fa-solid fa-list-check"></i>
                                    <p>Manage Order</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                <!-- Task -->
                @if($canTasks)
                    <li class="nav-item has-treeview {{ request()->routeIs('tasks.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-tasks"></i>
                            <p>
                                Task
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @if($role === 'admin')
                                <li class="nav-item">
                                    <a href="{{ route('tasks.create') }}" class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}">
                                        <i class="fa-solid fa-circle-plus"></i>
                                        <p>Add Task</p>
                                    </a>
                                </li>
                            @endif
                            <li class="nav-item">
                                <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}">
                                    <i class="fa-solid fa-list-check"></i>
                                    <p>Manage Task</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                @if($canMachine || $canStandards)
                    <li class="nav-header">Measure</li>
                @endif

                <!-- Machine -->
                @if($canMachine)
                    <li class="nav-item has-treeview {{ request()->routeIs('machines.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('machines.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-robot"></i>
                            <p>
                                Machine
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="fa-solid fa-circle-plus"></i>
                                    <p>Add Machine</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="fa-solid fa-list-check"></i>
                                    <p>Manage Machine</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                <!-- Standard -->
                @if($canStandards)
                    <li class="nav-item has-treeview {{ request()->routeIs('standards.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('standards.*') ? 'active' : '' }}">
                            <i class="fa-brands fa-creative-commons"></i>
                            <p>
                                Standard
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('standards.index') }}" class="nav-link {{ request()->routeIs('standards.index') ? 'active' : '' }}">
                                    <i class="fa-solid fa-circle-plus"></i>
                                    <p>Add Standard</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('standards.index') }}" class="nav-link {{ request()->routeIs('standards.index') ? 'active' : '' }}">
                                    <i class="fa-solid fa-list-check"></i>
                                    <p>Manage Standard</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                @if($canCertificates)
                    <li class="nav-header">Certificate</li>

                    <!-- Calibration Certificate -->
                    <li class="nav-item has-treeview {{ request()->routeIs('certificates.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('certificates.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-certificate"></i>
                            <p>
                                Calibration Certificate
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('certificates.home') }}" class="nav-link {{ request()->routeIs('certificates.home') ? 'active' : '' }}">
                                    <i class="fa-solid fa-circle-plus"></i>
                                    <p>Add Certificate</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('certificates.index') }}" class="nav-link {{ request()->routeIs('certificates.index') || request()->routeIs('certificates.show') || request()->routeIs('certificates.edit') ? 'active' : '' }}">
                                    <i class="fa-solid fa-list-check"></i>
                                    <p>Manage Certificate</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                <!-- Pages -->
                <li class="nav-item has-treeview {{ request()->routeIs('pages.*') || request()->routeIs('invoices.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('pages.*') || request()->routeIs('invoices.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-book"></i>
                        <p>
                            Pages
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('invoices.index') }}" class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                                <p>Invoice</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-header">Setting</li>

                <!-- Settings -->
                <li class="nav-item has-treeview {{ request()->routeIs('profile.*') || request()->routeIs('settings.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('profile.*') || request()->routeIs('settings.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-gear"></i>
                        <p>
                            Settings
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('profile.view') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                                <i class="fa-solid fa-image-portrait"></i>
                                <p>{{ $roleLabel }} Profile</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fa-solid fa-list-check"></i>
                                <p>Settings</p>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- ===== Access Management (Admin Only) ===== --}}
                @if(Auth::user() && Auth::user()->role === 'admin')
                    <li class="nav-header">Access Management</li>

                    {{-- Permission Management --}}
                    <li class="nav-item has-treeview {{ request()->routeIs('admin.permissions.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-shield-alt"></i>
                            <p>
                                Permissions
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.permissions.index') }}"
                                   class="nav-link {{ request()->routeIs('admin.permissions.index') ? 'active' : '' }}">
                                    <i class="fa-solid fa-user-lock"></i>
                                    <p>User Permissions</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- User Groups --}}
                    <li class="nav-item has-treeview {{ request()->routeIs('admin.groups.*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ request()->routeIs('admin.groups.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-layer-group"></i>
                            <p>
                                User Groups
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('admin.groups.create') }}"
                                   class="nav-link {{ request()->routeIs('admin.groups.create') ? 'active' : '' }}">
                                    <i class="fa-solid fa-circle-plus"></i>
                                    <p>Add Group</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.groups.index') }}"
                                   class="nav-link {{ request()->routeIs('admin.groups.index') ? 'active' : '' }}">
                                    <i class="fa-solid fa-list-check"></i>
                                    <p>Manage Groups</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Audit Logs --}}
                    <li class="nav-item">
                        <a href="{{ route('audit-logs.index') }}" class="nav-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-history text-danger"></i>
                            <p>
                                Audit Logs
                                <span class="badge badge-danger right">Live</span>
                            </p>
                        </a>
                    </li>
                @endif

            </ul>

            <!-- Logout -->
            <ul class="nav nav-pills nav-sidebar flex-column mt-auto">
                <li class="nav-item">
                    <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </nav>
    </div>
</aside>

<style>
    /* Brand Logo - Following AdminLTE pattern */
    .brand-link {
        display: flex !important;
        align-items: center !important;
        padding: 10px 12px !important;
    }

    .brand-logo-circle {
        width: 33px;
        height: 33px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 8px;
        overflow: hidden;
        flex-shrink: 0;
    }

    .brand-logo-circle img {
        width: 80%;
        height: 80%;
        object-fit: contain;
    }

    .brand-text {
        font-size: 14px;
        font-weight: 300;
        white-space: nowrap;
    }

    /* User Avatar */
    .user-avatar-circle {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #17a2b8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: bold;
        color: white;
    }

    /* Sidebar user panel - Follow AdminLTE pattern */
    .user-panel {
        margin: 8px 0 !important;
        padding: 0 10px !important;
    }

    .user-panel .info {
        line-height: 1.2;
        margin-left: 8px;
    }

    .user-panel .info .d-block {
        font-size: 13px;
    }

    /* Active menu styling */
    .nav-sidebar .nav-link.active {
        background-color: #007bff;
        color: #fff;
    }

    .nav-sidebar .nav-link.active i {
        color: #fff;
    }

    /* Treeview menu open styling */
    .nav-sidebar .nav-item.menu-open > .nav-link {
        background-color: rgba(255, 255, 255, 0.1);
    }

    /* Submenu active item */
    .nav-sidebar .nav-treeview .nav-link.active {
        background-color: #007bff;
        color: #fff;
    }

    .nav-sidebar .nav-treeview .nav-link.active i {
        color: #fff;
    }

    /* Hover effects */
    .nav-sidebar .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }

    /* Collapsed sidebar */
    .sidebar-collapse .brand-link {
        justify-content: center !important;
        padding: 12px 5px !important;
    }

    .sidebar-collapse .brand-logo-circle {
        margin-right: 0 !important;
    }

    .sidebar-collapse .brand-text {
        display: none !important;
    }

    .sidebar-collapse .user-panel .info {
        display: none !important;
    }

    .sidebar-collapse .user-panel {
        justify-content: center !important;
    }
</style>
