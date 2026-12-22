<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#2563eb">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Simple Sales CRM')</title>
    <link rel="manifest" href="/manifest.json">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --crm-bg: #f8fafc;
            --crm-primary: #2563eb;
            --crm-border: #e2e8f0;
            --crm-text: #0f172a;
            --crm-muted: #64748b;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--crm-bg);
            color: var(--crm-text);
            padding-bottom: 76px;
        }
        @media (min-width: 992px) {
            body { padding-bottom: 32px; }
        }
        .top-header {
            background: #ffffff;
            border-bottom: 1px solid var(--crm-border);
        }
        .top-search {
            background: #f1f5f9;
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 7px 14px 7px 36px;
            font-size: 0.875rem;
            width: 280px;
        }
        .top-search:focus {
            background: #fff;
            border-color: var(--crm-primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        .sub-nav {
            background: #ffffff;
            border-bottom: 1px solid var(--crm-border);
        }
        .sub-nav .nav-link {
            color: var(--crm-muted);
            font-weight: 500;
            font-size: 0.875rem;
            padding: 12px 14px;
            border-bottom: 2px solid transparent;
            border-radius: 0;
        }
        .sub-nav .nav-link:hover {
            color: var(--crm-text);
        }
        .sub-nav .nav-link.active {
            color: var(--crm-primary);
            border-bottom-color: var(--crm-primary);
            font-weight: 600;
        }
        .icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid var(--crm-border);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            text-decoration: none;
        }
        .icon-btn:hover {
            background: #f1f5f9;
            color: var(--crm-text);
        }
        .stat-card, .crm-card {
            background: #ffffff;
            border: 1px solid var(--crm-border);
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .crm-card-header {
            background: #ffffff;
            border-bottom: 1px solid var(--crm-border);
            padding: 14px 18px;
            border-top-left-radius: 14px;
            border-top-right-radius: 14px;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .crm-table thead th {
            background: #f8fafc;
            color: var(--crm-muted);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--crm-border);
            padding: 12px 16px;
        }
        .crm-table tbody td {
            padding: 13px 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.875rem;
        }
        .crm-table tbody tr:hover {
            background-color: #f8fafc;
        }
        .crm-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .form-control, .form-select {
            border-color: var(--crm-border);
            border-radius: 10px;
            font-size: 0.875rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--crm-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .btn {
            border-radius: 10px;
            font-weight: 500;
        }
        .kpi-blue { background: #eff6ff; border-color: #dbeafe; }
        .kpi-purple { background: #f5f3ff; border-color: #ede9fe; }
        .kpi-green { background: #ecfdf5; border-color: #d1fae5; }
        .kpi-amber { background: #fff7ed; border-color: #ffedd5; }
        .kanban-col {
            min-width: 270px;
            max-width: 290px;
            background: #f1f5f9;
            border: 1px solid var(--crm-border);
            border-radius: 14px;
            padding: 12px;
        }
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            border-top: 1px solid var(--crm-border);
            z-index: 1030;
            display: flex;
            justify-content: space-around;
            padding: 8px 0;
        }
        .mobile-bottom-nav a {
            text-decoration: none;
            color: var(--crm-muted);
            font-size: 0.72rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
        }
        .mobile-bottom-nav a.active {
            color: var(--crm-primary);
            font-weight: 600;
        }
        .mobile-bottom-nav i { font-size: 1.2rem; }
        #offline-banner { display: none; }
    </style>
    @stack('styles')
</head>
<body>
    <div id="offline-banner" class="bg-warning text-dark text-center py-1 small fw-semibold">
        <i class="bi bi-wifi-off"></i> You are offline. Viewing cached data.
    </div>

    @auth
    <header class="top-header sticky-top">
        <div class="container-fluid px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <a class="text-decoration-none d-flex align-items-center gap-2 fw-bold fs-5 text-dark" href="{{ route('dashboard') }}">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary text-white" style="width:34px;height:34px;">
                        <i class="bi bi-briefcase-fill fs-6"></i>
                    </span>
                    <span>SalesCRM</span>
                </a>
                <form action="{{ route('leads.index') }}" method="GET" class="position-relative d-none d-md-block">
                    <i class="bi bi-search position-absolute text-muted" style="left:12px;top:9px;font-size:0.85rem;"></i>
                    <input type="text" name="search" class="top-search" placeholder="Search leads, phones, companies..." value="{{ request('search') }}">
                </form>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('leads.create') }}" class="btn btn-primary btn-sm px-3 py-2 rounded-3 fw-semibold d-none d-sm-inline-flex align-items-center gap-1">
                    <i class="bi bi-plus-lg"></i> Add Lead
                </a>
                <a href="{{ route('follow-ups.create') }}" class="btn btn-outline-primary btn-sm px-3 py-2 rounded-3 fw-semibold d-none d-md-inline-flex align-items-center gap-1">
                    <i class="bi bi-calendar-plus"></i> Task
                </a>

                @if(auth()->user()->isAdmin())
                <a href="{{ route('settings.index') }}" class="icon-btn d-none d-sm-inline-flex" title="Settings">
                    <i class="bi bi-gear"></i>
                </a>
                @endif

                @php
                    $unreadCount = \App\Models\CrmNotification::where('user_id', auth()->id())->whereNull('read_at')->count();
                @endphp
                <a href="{{ route('notifications.index') }}" class="icon-btn position-relative" title="Notifications">
                    <i class="bi bi-bell"></i>
                    @if($unreadCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem;">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>

                <div class="dropdown">
                    <button class="btn btn-link text-dark dropdown-toggle text-decoration-none d-flex align-items-center gap-2 p-1" data-bs-toggle="dropdown">
                        <span class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width:34px;height:34px;font-size:0.85rem;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="d-none d-lg-inline small fw-semibold">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                        <li><span class="dropdown-item-text small text-muted">{{ ucfirst(auth()->user()->role) }} Account</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('notifications.index') }}"><i class="bi bi-bell me-2"></i>Notifications</a></li>
                        @if(auth()->user()->isAdmin())
                            <li><a class="dropdown-item" href="{{ route('users.index') }}"><i class="bi bi-people me-2"></i>Sales Reps</a></li>
                            <li><a class="dropdown-item" href="{{ route('integrations.index') }}"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Google Sheets Sync</a></li>
                            <li><a class="dropdown-item" href="{{ route('automations.index') }}"><i class="bi bi-lightning me-2"></i>Automations</a></li>
                            <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <nav class="sub-nav d-none d-lg-block">
            <div class="container-fluid px-4">
                <ul class="nav">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('leads.*') ? 'active' : '' }}" href="{{ route('leads.index') }}">Leads</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pipeline.*') ? 'active' : '' }}" href="{{ route('pipeline.index') }}">Pipeline</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Customers</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('follow-ups.*') ? 'active' : '' }}" href="{{ route('follow-ups.index') }}">Follow-ups</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}" href="{{ route('calendar.index') }}">Calendar</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">Reports</a></li>
                </ul>
            </div>
        </nav>
    </header>
    @endauth

    <main class="container-fluid px-3 px-lg-4 py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    @auth
    <div class="mobile-bottom-nav d-lg-none">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i><span>Home</span>
        </a>
        <a href="{{ route('leads.index') }}" class="{{ request()->routeIs('leads.*') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i><span>Leads</span>
        </a>
        <a href="{{ route('pipeline.index') }}" class="{{ request()->routeIs('pipeline.*') ? 'active' : '' }}">
            <i class="bi bi-kanban"></i><span>Pipeline</span>
        </a>
        <a href="{{ route('follow-ups.index') }}" class="{{ request()->routeIs('follow-ups.*') ? 'active' : '' }}">
            <i class="bi bi-check2-square"></i><span>Tasks</span>
        </a>
        <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <i class="bi bi-building"></i><span>Customers</span>
        </a>
    </div>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
        function updateOnlineStatus() {
            const banner = document.getElementById('offline-banner');
            if (banner) banner.style.display = navigator.onLine ? 'none' : 'block';
        }
        window.addEventListener('online', updateOnlineStatus);
        window.addEventListener('offline', updateOnlineStatus);
        updateOnlineStatus();
    </script>
    @stack('scripts')
</body>
</html>
