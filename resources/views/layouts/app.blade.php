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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --crm-bg: #f6f8fb;
            --crm-surface: #ffffff;
            --crm-border: #e5e7eb;
            --crm-border-light: #f1f5f9;
            --crm-primary: #2563eb;
            --crm-primary-dark: #1d4ed8;
            --crm-ink: #0f172a;
            --crm-text: #1e293b;
            --crm-muted: #64748b;
            --crm-shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04);
            --crm-shadow: 0 1px 3px rgba(15, 23, 42, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
            --crm-shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.07), 0 4px 10px -4px rgba(15, 23, 42, 0.04);
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--crm-bg);
            color: var(--crm-text);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            padding-bottom: 80px;
            font-size: 0.92rem;
        }
        @media (min-width: 992px) {
            body { padding-bottom: 40px; }
        }
        .crm-shell {
            max-width: 1440px;
            margin: 0 auto;
        }

        /* Header & Navigation */
        .top-header {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--crm-border);
            z-index: 1030;
        }
        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.28);
        }
        .top-search {
            background: #f1f5f9;
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 8px 14px 8px 38px;
            font-size: 0.85rem;
            width: 300px;
            transition: all 0.15s ease;
            color: var(--crm-ink);
        }
        .top-search::placeholder { color: #94a3b8; }
        .top-search:focus {
            background: #ffffff;
            border-color: var(--crm-primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .sub-nav {
            background: #ffffff;
            border-top: 1px solid #f1f5f9;
        }
        .sub-nav .nav-link {
            color: var(--crm-muted);
            font-weight: 500;
            font-size: 0.84rem;
            padding: 11px 14px;
            border-bottom: 2px solid transparent;
            border-radius: 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.15s ease, border-color 0.15s ease;
            white-space: nowrap;
        }
        .sub-nav .nav-link i {
            font-size: 0.92rem;
            opacity: 0.8;
        }
        .sub-nav .nav-link:hover {
            color: var(--crm-ink);
        }
        .sub-nav .nav-link.active {
            color: var(--crm-primary);
            border-bottom-color: var(--crm-primary);
            font-weight: 600;
        }
        .sub-nav .nav-link.active i { opacity: 1; }

        .icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid var(--crm-border);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .icon-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: var(--crm-ink);
        }
        .user-trigger {
            background: #ffffff;
            border: 1px solid var(--crm-border);
            border-radius: 999px;
            padding: 3px 10px 3px 4px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--crm-ink);
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .user-trigger:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }
        .user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            color: #fff;
            font-size: 0.78rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Surfaces & Cards */
        .stat-card, .crm-card {
            background: var(--crm-surface);
            border: 1px solid var(--crm-border);
            border-radius: 14px;
            box-shadow: var(--crm-shadow);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .crm-card-header {
            background: #ffffff;
            border-bottom: 1px solid var(--crm-border-light);
            padding: 14px 18px;
            border-top-left-radius: 14px;
            border-top-right-radius: 14px;
            font-weight: 600;
            font-size: 0.92rem;
            color: var(--crm-ink);
        }
        .kpi-card {
            background: #ffffff;
            border: 1px solid var(--crm-border);
            border-radius: 14px;
            padding: 18px;
            box-shadow: var(--crm-shadow);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--crm-shadow-md);
        }
        .kpi-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
        .kpi-blue { background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; }
        .kpi-purple { background: #f5f3ff; color: #7c3aed; border: 1px solid #ede9fe; }
        .kpi-green { background: #ecfdf5; color: #059669; border: 1px solid #d1fae5; }
        .kpi-amber { background: #fff7ed; color: #d97706; border: 1px solid #ffedd5; }

        /* Typography & Page Header */
        .page-title {
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--crm-ink);
            margin-bottom: 2px;
        }
        .page-subtitle {
            font-size: 0.84rem;
            color: var(--crm-muted);
        }

        /* Tables */
        .crm-table {
            margin-bottom: 0;
        }
        .crm-table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--crm-border);
            padding: 12px 16px;
            white-space: nowrap;
        }
        .crm-table tbody td {
            padding: 13px 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.86rem;
            color: var(--crm-text);
            vertical-align: middle;
        }
        .crm-table tbody tr:last-child td {
            border-bottom: none;
        }
        .crm-table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Pills & Badges */
        .crm-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.73rem;
            font-weight: 600;
            line-height: 1.2;
        }

        /* Forms & Buttons */
        .form-label {
            color: #334155;
            font-weight: 600;
            font-size: 0.8rem;
            margin-bottom: 5px;
        }
        .form-control, .form-select {
            border-color: var(--crm-border);
            border-radius: 10px;
            font-size: 0.86rem;
            color: var(--crm-ink);
            padding: 8px 12px;
        }
        .form-control-sm, .form-select-sm {
            padding: 5px 10px;
            font-size: 0.8rem;
            border-radius: 8px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--crm-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .btn {
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.84rem;
            transition: all 0.15s ease;
        }
        .btn-primary {
            background: var(--crm-primary);
            border-color: var(--crm-primary);
            box-shadow: 0 1px 2px rgba(37, 99, 235, 0.25);
        }
        .btn-primary:hover {
            background: var(--crm-primary-dark);
            border-color: var(--crm-primary-dark);
        }
        .btn-sm {
            font-size: 0.8rem;
            border-radius: 8px;
        }

        /* Empty States */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--crm-muted);
        }
        .empty-state i {
            font-size: 2rem;
            color: #cbd5e1;
            display: block;
            margin-bottom: 8px;
        }

        /* Kanban Fallback */
        .kanban-col {
            min-width: 280px;
            max-width: 300px;
            background: #f1f5f9;
            border: 1px solid var(--crm-border);
            border-radius: 14px;
            padding: 12px;
        }

        /* Mobile Bottom Nav */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-top: 1px solid var(--crm-border);
            z-index: 1030;
            display: flex;
            justify-content: space-around;
            padding: 6px 4px 10px;
            box-shadow: 0 -2px 10px rgba(15, 23, 42, 0.04);
        }
        .mobile-bottom-nav a {
            text-decoration: none;
            color: var(--crm-muted);
            font-size: 0.68rem;
            font-weight: 500;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            padding: 4px 10px;
            border-radius: 10px;
            transition: all 0.15s ease;
        }
        .mobile-bottom-nav a.active {
            color: var(--crm-primary);
            background: #eff6ff;
            font-weight: 600;
        }
        .mobile-bottom-nav i { font-size: 1.15rem; }

        /* Dropdowns & Alerts */
        .dropdown-menu {
            border-radius: 12px;
            border: 1px solid var(--crm-border);
            box-shadow: var(--crm-shadow-md);
            padding: 6px;
            font-size: 0.85rem;
        }
        .dropdown-item {
            border-radius: 8px;
            padding: 7px 12px;
        }
        .alert {
            border-radius: 12px;
            font-size: 0.86rem;
        }
        #offline-banner { display: none; }
    </style>
    @stack('styles')
</head>
<body>
    <div id="offline-banner" class="bg-warning text-dark text-center py-1 small fw-semibold">
        <i class="bi bi-wifi-off me-1"></i> You are offline. Viewing cached data.
    </div>

    @auth
    <header class="top-header sticky-top">
        <div class="crm-shell px-3 px-lg-4 py-2 d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <a class="text-decoration-none d-flex align-items-center gap-2 fw-bold text-dark" href="{{ route('dashboard') }}" style="font-size:1.05rem;letter-spacing:-0.02em;">
                    <span class="brand-mark"><i class="bi bi-briefcase-fill" style="font-size:0.95rem;"></i></span>
                    <span>Sales<span class="text-primary">CRM</span></span>
                </a>
                <form action="{{ route('leads.index') }}" method="GET" class="position-relative d-none d-md-block">
                    <i class="bi bi-search position-absolute text-muted" style="left:12px;top:9px;font-size:0.84rem;"></i>
                    <input type="text" name="search" class="top-search" placeholder="Search leads, phones, companies..." value="{{ request('search') }}">
                </form>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('leads.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold d-none d-sm-inline-flex align-items-center gap-1">
                    <i class="bi bi-plus-lg"></i> Add Lead
                </a>
                <a href="{{ route('follow-ups.create') }}" class="btn btn-light border btn-sm px-3 py-2 fw-semibold d-none d-md-inline-flex align-items-center gap-1">
                    <i class="bi bi-calendar-plus text-primary"></i> Task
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
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.58rem;padding:3px 5px;">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>

                <div class="dropdown">
                    <button class="user-trigger dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="d-none d-lg-inline small fw-semibold">{{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-3 py-2 border-bottom mb-1">
                            <div class="fw-semibold small text-dark">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size:0.74rem;">{{ ucfirst(auth()->user()->role) }} Account</div>
                        </li>
                        <li><a class="dropdown-item" href="{{ route('notifications.index') }}"><i class="bi bi-bell me-2 text-muted"></i>Notifications</a></li>
                        @if(auth()->user()->isAdmin())
                            <li><a class="dropdown-item" href="{{ route('users.index') }}"><i class="bi bi-people me-2 text-muted"></i>Sales Reps</a></li>
                            <li><a class="dropdown-item" href="{{ route('integrations.index') }}"><i class="bi bi-file-earmark-spreadsheet me-2 text-success"></i>Google Sheets Sync</a></li>
                            <li><a class="dropdown-item" href="{{ route('automations.index') }}"><i class="bi bi-lightning me-2 text-warning"></i>Automations</a></li>
                            <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="bi bi-gear me-2 text-muted"></i>Settings</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger fw-medium" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <nav class="sub-nav d-none d-lg-block">
            <div class="crm-shell px-4">
                <ul class="nav">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('leads.*') ? 'active' : '' }}" href="{{ route('leads.index') }}"><i class="bi bi-person-lines-fill"></i> Leads</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pipeline.*') ? 'active' : '' }}" href="{{ route('pipeline.index') }}"><i class="bi bi-kanban"></i> Pipeline</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}"><i class="bi bi-building"></i> Customers</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('follow-ups.*') ? 'active' : '' }}" href="{{ route('follow-ups.index') }}"><i class="bi bi-check2-square"></i> Follow-ups</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}" href="{{ route('calendar.index') }}"><i class="bi bi-calendar3"></i> Calendar</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}"><i class="bi bi-bar-chart-line"></i> Reports</a></li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('integrations.*') ? 'active' : '' }}" href="{{ route('integrations.index') }}"><i class="bi bi-file-earmark-spreadsheet"></i> Sheets Sync</a></li>
                    @endif
                </ul>
            </div>
        </nav>
    </header>
    @endauth

    <main class="crm-shell px-3 px-lg-4 py-4">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm">
                <ul class="mb-0 ps-3">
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
            <i class="bi bi-grid-1x2"></i><span>Home</span>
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

    @auth
    <!-- Reminder Sound Toggle & Live Toast -->
    <div id="crmToastContainer" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080; margin-bottom: 64px;"></div>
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

        @auth
        // Reminder Ring / Chime (Web Audio API - zero external files)
        (function () {
            let audioCtx = null;
            const SOUND_KEY = 'crm_reminder_sound';
            const LAST_ID_KEY = 'crm_last_notified_id';

            function isSoundEnabled() {
                return localStorage.getItem(SOUND_KEY) !== 'off';
            }

            function unlockAudio() {
                if (!audioCtx && (window.AudioContext || window.webkitAudioContext)) {
                    audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                }
                if (audioCtx && audioCtx.state === 'suspended') {
                    audioCtx.resume().catch(() => {});
                }
            }
            document.addEventListener('click', unlockAudio, { once: true });
            document.addEventListener('touchstart', unlockAudio, { once: true });

            window.playCrmRing = function () {
                if (!isSoundEnabled()) return;
                unlockAudio();
                if (!audioCtx) return;

                const notes = [880, 1174.66, 880, 1174.66];
                notes.forEach((freq, i) => {
                    const start = audioCtx.currentTime + i * 0.22;
                    const osc = audioCtx.createOscillator();
                    const gain = audioCtx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, start);
                    gain.gain.setValueAtTime(0.001, start);
                    gain.gain.exponentialRampToValueAtTime(0.22, start + 0.03);
                    gain.gain.exponentialRampToValueAtTime(0.001, start + 0.2);
                    osc.connect(gain);
                    gain.connect(audioCtx.destination);
                    osc.start(start);
                    osc.stop(start + 0.21);
                });
            };

            function showReminderToast(item) {
                const container = document.getElementById('crmToastContainer');
                if (!container) return;
                const el = document.createElement('div');
                el.className = 'toast show border-0 shadow-lg';
                el.style.cssText = 'border-radius:12px;overflow:hidden;min-width:290px;';
                el.innerHTML =
                    '<div class="toast-header bg-primary text-white">' +
                        '<i class="bi bi-bell-fill me-2"></i>' +
                        '<strong class="me-auto small">' + (item.title || 'Reminder') + '</strong>' +
                        '<button type="button" class="btn-close btn-close-white" aria-label="Close"></button>' +
                    '</div>' +
                    '<div class="toast-body bg-white small">' +
                        '<div class="text-dark mb-2">' + (item.body || '') + '</div>' +
                        '<div class="d-flex gap-2">' +
                            '<a href="{{ route('notifications.index') }}" class="btn btn-primary btn-sm flex-grow-1">Open Notifications</a>' +
                            '<button type="button" class="btn btn-light border btn-sm" data-dismiss-toast>Dismiss</button>' +
                        '</div>' +
                    '</div>';
                el.querySelectorAll('.btn-close, [data-dismiss-toast]').forEach(btn => {
                    btn.addEventListener('click', () => el.remove());
                });
                container.appendChild(el);
                setTimeout(() => { if (el.parentNode) el.remove(); }, 15000);
            }

            async function checkNewReminders() {
                try {
                    const res = await fetch('{{ route('notifications.unread-check') }}', { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (!data.latest) return;

                    const lastId = parseInt(localStorage.getItem(LAST_ID_KEY) || '0', 10);
                    if (data.latest.id > lastId) {
                        localStorage.setItem(LAST_ID_KEY, String(data.latest.id));
                        if (lastId > 0) {
                            window.playCrmRing();
                            showReminderToast(data.latest);
                            if (window.Notification && Notification.permission === 'granted') {
                                new Notification(data.latest.title, { body: data.latest.body, icon: '/icons/icon-192.png' });
                            }
                        }
                    }
                } catch (e) {}
            }

            checkNewReminders();
            setInterval(checkNewReminders, 30000);
        })();
        @endauth
    </script>
    @stack('scripts')
</body>
</html>
