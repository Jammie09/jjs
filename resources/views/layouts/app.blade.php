<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }} | Bar System</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @livewireStyles
</head>

<body>
<div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
        <div class="sidebar-header">
            <a class="brand-mark" href="{{ route('dashboard') }}">
                <span class="brand-icon"><i class="bi bi-cup-straw" aria-hidden="true"></i></span>
                <span class="brand-copy">
                    <span class="brand-title">{{ config('app.name') }}</span>
                    <span class="brand-subtitle">Bar Management</span>
                </span>
            </a>
        </div>

        <nav class="sidebar-nav">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <span class="nav-icon"><i class="bi bi-speedometer2"></i></span>
                <span class="nav-text">Dashboard</span>
            </a>
            <a class="nav-link {{ request()->routeIs('bar.pos') ? 'active' : '' }}" href="{{ route('bar.pos') }}">
                <span class="nav-icon"><i class="bi bi-cup-hot"></i></span>
                <span class="nav-text">Bar POS</span>
            </a>
            <a class="nav-link {{ request()->routeIs('bar.orders') ? 'active' : '' }}" href="{{ route('bar.orders') }}">
                <span class="nav-icon"><i class="bi bi-receipt"></i></span>
                <span class="nav-text">Orders</span>
            </a>
            <a class="nav-link {{ request()->routeIs('bar.bills', 'admin.bills') ? 'active' : '' }}" href="{{ route('admin.bills') }}">
                <span class="nav-icon"><i class="bi bi-file-earmark-text"></i></span>
                <span class="nav-text">Bills</span>
            </a>
            <a class="nav-link {{ request()->routeIs('bar.inventory') ? 'active' : '' }}" href="{{ route('bar.inventory') }}">
                <span class="nav-icon"><i class="bi bi-box-seam"></i></span>
                <span class="nav-text">Inventory</span>
            </a>

            @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('manager'))
            <hr style="border-color: rgba(255,255,255,0.08); margin: 0.5rem 1rem;">
            <a class="nav-link {{ request()->routeIs('bar.reports') ? 'active' : '' }}" href="{{ route('bar.reports') }}">
                <span class="nav-icon"><i class="bi bi-bar-chart-line"></i></span>
                <span class="nav-text">Reports</span>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.sales') ? 'active' : '' }}" href="{{ route('admin.sales') }}">
                <span class="nav-icon"><i class="bi bi-graph-up"></i></span>
                <span class="nav-text">Sales Reconciliation</span>
            </a>
            @endif

            @if(auth()->user()->hasRole('admin'))
            <hr style="border-color: rgba(255,255,255,0.08); margin: 0.5rem 1rem;">
            <p style="font-size: 0.75rem; text-transform: uppercase; color: rgba(255,255,255,0.5); padding: 0.5rem 1rem; margin: 0;">Admin Tools</p>
            <a class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}">
                <span class="nav-icon"><i class="bi bi-person-plus"></i></span>
                <span class="nav-text">Manage Staff</span>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.inventory') ? 'active' : '' }}" href="{{ route('admin.inventory') }}">
                <span class="nav-icon"><i class="bi bi-tools"></i></span>
                <span class="nav-text">Manage Inventory</span>
            </a>
            <a class="nav-link {{ request()->routeIs('bar.staff') ? 'active' : '' }}" href="{{ route('bar.staff') }}">
                <span class="nav-icon"><i class="bi bi-people"></i></span>
                <span class="nav-text">Staff List</span>
            </a>
            @endif
        </nav>

        <div class="sidebar-user">
            <img class="avatar-img avatar-md sidebar-user-avatar"
                 src="{{ asset('assets/images/avatar/avatar.jpg') }}"
                 alt="{{ auth()->user()->name }}">
            <strong>{{ auth()->user()->name }}</strong>
            <small>{{ auth()->user()->roles->first()->name ?? 'Staff' }}</small>
        </div>

        <div class="sidebar-footer">
            <span class="status-dot"></span>
            <span class="sidebar-footer-text">Bar system active</span>
        </div>
    </aside>

    <div class="admin-main">
        <nav class="navbar admin-navbar navbar-expand bg-white">
            <div class="container-fluid px-3 px-lg-4">
                <button class="sidebar-toggle" type="button" data-sidebar-toggle
                        aria-controls="adminSidebar" aria-expanded="true" aria-label="Toggle sidebar">
                    <span></span><span></span><span></span>
                </button>

                <div class="navbar-actions ms-auto d-flex align-items-center gap-2">
                    <button class="icon-button theme-toggle" type="button" data-theme-toggle
                            aria-label="Switch color theme" title="Switch color theme">
                        <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
                    </button>

                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <main class="admin-content container-fluid px-3 px-lg-4 py-4">
            @isset($header)
                <div class="page-header mb-4">
                    {{ $header }}
                </div>
            @endisset

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>

@livewireScripts
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>