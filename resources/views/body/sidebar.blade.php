<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{route('dashboard')}}" class="brand-link">
        <div class="brand-logo-circle">
            <img src="{{asset('assets')}}/dist/img/favicon.png" alt="Peerless Logo">
        </div>
        <span class="brand-text font-weight-light">Peerless</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                @php
                    $user = Auth::user();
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
                <a href="{{route('profile.view')}}" class="d-block">{{ $user->name ?? 'Guest' }}</a>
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
                    <a href="{{route('dashboard')}}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Company - User can view -->
                <li class="nav-item has-treeview {{ request()->routeIs('companies.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('companies.*') ? 'active' : '' }}">
                        <i class="fas fa-building"></i>
                        <p>
                            Company
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('companies.index') }}" class="nav-link {{ request()->routeIs('companies.index') ? 'active' : '' }}">
                                <i class="fas fa-list-check"></i>
                                <p>View Companies</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Order - User can view -->
                <li class="nav-item has-treeview {{ request()->routeIs('orders.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                        <i class="fas fa-list"></i>
                        <p>
                            Order
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('orders.index') }}" class="nav-link {{ request()->routeIs('orders.index') ? 'active' : '' }}">
                                <i class="fas fa-list-check"></i>
                                <p>View Orders</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Task - User can view and update status -->
                <li class="nav-item has-treeview {{ request()->routeIs('tasks.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                        <i class="fas fa-tasks"></i>
                        <p>
                            Task
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}">
                                <i class="fas fa-list-check"></i>
                                <p>Manage Task</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Standards - User can view -->
                <li class="nav-item has-treeview {{ request()->routeIs('standards.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('standards.*') ? 'active' : '' }}">
                        <i class="fas fa-balance-scale"></i>
                        <p>
                            Standards
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('standards.index') }}" class="nav-link {{ request()->routeIs('standards.index') ? 'active' : '' }}">
                                <i class="fas fa-list-check"></i>
                                <p>View Standards</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-header">Setting</li>

                <!-- Profile Settings -->
                <li class="nav-item has-treeview {{ request()->routeIs('profile.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="fas fa-gear"></i>
                        <p>
                            Settings
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('profile.view') }}" class="nav-link {{ request()->routeIs('profile.view') ? 'active' : '' }}">
                                <i class="fas fa-user"></i>
                                <p>Profile</p>
                            </a>
                        </li>
                    </ul>
                </li>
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

    /* Sidebar user panel */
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
