<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lottery Management System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
        }
        body { background-color: #f4f6f9; }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(135deg, #1e3a5f 0%, #0d1b2a 100%);
            color: #fff;
            overflow-y: auto;
            z-index: 1000;
        }
        .sidebar .brand {
            padding: 1.5rem 1rem;
            font-size: 1.1rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
            border-radius: 0.375rem;
            margin: 2px 0.5rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,0.1);
        }
        .sidebar .nav-link i { width: 24px; text-align: center; margin-right: 8px; }
        .sidebar .nav-header {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.4);
            padding: 1rem 1rem 0.3rem;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #dee2e6;
            padding: 0.75rem 1.5rem;
        }
        .content-wrapper { padding: 1.5rem; }
        .stat-card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        .stat-card .card-body { padding: 1.25rem; }
        .badge-balanced { background-color: #198754; }
        .badge-shortage { background-color: #dc3545; }
        .badge-excess { background-color: #0d6efd; }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand">
            <i class="bi bi-ticket-perforated"></i> Lottery MS
        </div>
        <nav class="mt-2">
            <div class="nav-header">Main</div>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="nav-header">Inventory</div>
            <a class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}" href="{{ route('inventory.index') }}">
                <i class="bi bi-box-seam"></i> Stock Management
            </a>
            <a class="nav-link {{ request()->routeIs('inventory.lottery-types*') ? 'active' : '' }}" href="{{ route('inventory.lottery-types') }}">
                <i class="bi bi-tags"></i> Lottery Types
            </a>
            <a class="nav-link {{ request()->routeIs('distributions.*') ? 'active' : '' }}" href="{{ route('distributions.index') }}">
                <i class="bi bi-truck"></i> Distributions
            </a>

            <div class="nav-header">Assistants</div>
            <a class="nav-link {{ request()->routeIs('assistants.*') ? 'active' : '' }}" href="{{ route('assistants.index') }}">
                <i class="bi bi-people"></i> Sales Assistants
            </a>
            <a class="nav-link {{ request()->routeIs('settlements.*') ? 'active' : '' }}" href="{{ route('settlements.index') }}">
                <i class="bi bi-cash-stack"></i> Settlements (C+W)
            </a>

            <div class="nav-header">Finance</div>
            <a class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}" href="{{ route('expenses.index') }}">
                <i class="bi bi-receipt"></i> Expenses
            </a>

            @if(auth()->user()->isAdmin())
            <a class="nav-link {{ request()->routeIs('accounting.*') ? 'active' : '' }}" href="{{ route('accounting.index') }}">
                <i class="bi bi-calculator"></i> Daily AC Reports
            </a>

            <div class="nav-header">Reports & Admin</div>
            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                <i class="bi bi-graph-up"></i> Reports
            </a>
            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                <i class="bi bi-person-gear"></i> User Management
            </a>
            <a class="nav-link {{ request()->routeIs('audit.*') ? 'active' : '' }}" href="{{ route('audit.index') }}">
                <i class="bi bi-journal-text"></i> Audit Logs
            </a>
            @endif
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0">@yield('page-title', 'Dashboard')</h5>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">
                    <i class="bi bi-person-circle"></i>
                    {{ auth()->user()->name }}
                    <span class="badge bg-secondary">{{ ucfirst(str_replace('_', '-', auth()->user()->role)) }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="content-wrapper">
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

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
