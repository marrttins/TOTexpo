<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') | {{ $site['meta_title'] ?? 'TOTEXPO' }}</title>
    <meta name="description" content="{{ $site['meta_description'] ?? '' }}">
    <meta name="keywords" content="{{ $site['meta_keywords'] ?? '' }}">
    @if(!empty($site['favicon_path']))
        <link rel="icon" href="{{ asset($site['favicon_path']) }}">
    @endif
    <script>
        (function(){
            var t = localStorage.getItem('metis-theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', t);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* Metis Refined Neutral (Zinc + Blue 600) Tokens */
        :root, [data-bs-theme="light"] {
            --bs-body-bg: #fafafa;
            --bs-body-color: #18181b;
            --bs-border-color: #e4e4e7;
            --metis-bg: #fafafa;
            --metis-surface: #ffffff;
            --metis-subtle: #f4f4f5;
            --metis-border: #e4e4e7;
            --metis-text: #18181b;
            --metis-muted: #71717a;
            --metis-accent: #2563eb;
            --metis-accent-soft: rgba(37, 99, 235, 0.1);
            --orange: #2563eb;
            --gold: #52525b;
            --muted: #71717a;
            --border: #e4e4e7;
        }
        [data-bs-theme="dark"] {
            --bs-body-bg: #09090b;
            --bs-body-color: #fafafa;
            --bs-secondary-color: #a1a1aa;
            --bs-border-color: #27272a;
            --bs-tertiary-bg: #18181b;
            --metis-bg: #09090b;
            --metis-surface: #18181b;
            --metis-subtle: #27272a;
            --metis-border: #27272a;
            --metis-text: #fafafa;
            --metis-muted: #a1a1aa;
            --metis-accent: #3b82f6;
            --metis-accent-soft: rgba(59, 130, 246, 0.18);
            --orange: #3b82f6;
            --gold: #d4d4d8;
            --muted: #a1a1aa;
            --border: #27272a;
            color-scheme: dark;
        }

        body.admin-layout {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--metis-bg);
            color: var(--metis-text);
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Metis Top Header */
        .admin-header {
            position: sticky;
            top: 0;
            z-index: 1030;
            height: 62px;
            background: var(--metis-surface);
            border-bottom: 1px solid var(--metis-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--metis-text);
            font-weight: 700;
            font-size: 16px;
        }

        .admin-brand img {
            height: 30px;
            width: auto;
            border-radius: 6px;
        }

        /* Metis Wrapper & Sidebar */
        .admin-wrapper {
            display: flex;
            flex: 1;
            min-height: calc(100vh - 62px);
        }

        .admin-sidebar {
            width: 260px;
            flex-shrink: 0;
            background: var(--metis-surface);
            border-right: 1px solid var(--metis-border);
            padding: 18px 14px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--metis-muted);
            padding: 10px 12px 4px;
        }

        .admin-sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            color: var(--metis-muted);
            text-decoration: none;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .admin-sidebar .nav-link:hover {
            background: var(--metis-subtle);
            color: var(--metis-text);
        }

        .admin-sidebar .nav-link.active {
            background: var(--metis-accent-soft);
            color: var(--metis-accent);
            font-weight: 600;
        }

        .admin-main {
            flex: 1;
            min-width: 0;
            padding: 28px;
        }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .page-head h1 {
            font-size: 22px;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.02em;
        }

        /* Metis Hairline Cards & Utility Compatibility */
        .card {
            background: var(--metis-surface);
            border: 1px solid var(--metis-border);
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: none;
            color: var(--metis-text);
        }

        .grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }

        .admin-mobile-toggle { display: none; }
        .sidebar-backdrop { display: none; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .btn-primary {
            background: var(--metis-accent);
            border: 1px solid var(--metis-accent);
            color: #ffffff;
        }
        .btn-primary:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--metis-border);
            color: var(--metis-text);
        }
        .btn-outline:hover {
            background: var(--metis-subtle);
            border-color: var(--metis-muted);
            color: var(--metis-text);
        }

        .btn-danger {
            background: rgba(220, 38, 38, 0.1);
            border: 1px solid rgba(220, 38, 38, 0.25);
            color: #dc2626;
        }
        .btn-danger:hover {
            background: #dc2626;
            color: #ffffff;
        }

        .btn-sm { padding: 5px 11px; font-size: 12px; }

        .form-group { margin-bottom: 16px; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--metis-muted);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .form-control {
            width: 100%;
            background: var(--metis-surface);
            border: 1px solid var(--metis-border);
            border-radius: 8px;
            padding: 9px 12px;
            color: var(--metis-text);
            font-family: inherit;
            font-size: 14px;
        }
        .form-control::placeholder {
            color: var(--metis-muted);
        }
        .form-control:focus {
            outline: none;
            background: var(--metis-surface);
            color: var(--metis-text);
            border-color: var(--metis-accent);
            box-shadow: 0 0 0 3px var(--metis-accent-soft);
        }
        [data-bs-theme="dark"] select.form-control option {
            background: #18181b;
            color: #fafafa;
        }
        [data-bs-theme="dark"] .alert-success {
            background: rgba(22, 163, 74, 0.16);
            color: #86efac;
        }
        [data-bs-theme="dark"] .alert-error {
            background: rgba(220, 38, 38, 0.18);
            color: #fca5a5;
        }
        [data-bs-theme="dark"] .btn-danger {
            color: #fca5a5;
        }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .card { overflow-x: auto; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid var(--metis-border); vertical-align: middle; }
        th { color: var(--metis-muted); font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: var(--metis-accent-soft);
            color: var(--metis-accent);
        }

        .alert-success {
            background: rgba(22, 163, 74, 0.1);
            border: 1px solid rgba(22, 163, 74, 0.3);
            color: #15803d;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }
        .alert-error {
            background: rgba(220, 38, 38, 0.1);
            border: 1px solid rgba(220, 38, 38, 0.3);
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        @media (max-width: 1100px) {
            .grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 992px) {
            .admin-header { padding: 0 14px; }
            .admin-mobile-toggle { display: inline-flex; }
            .admin-sidebar {
                position: fixed;
                top: 62px;
                left: 0;
                bottom: 0;
                z-index: 1040;
                width: 260px;
                transform: translateX(-100%);
                transition: transform 0.25s ease;
                overflow-y: auto;
                box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
            }
            .admin-sidebar.open {
                transform: translateX(0);
            }
            .sidebar-backdrop.open {
                display: block;
                position: fixed;
                inset: 62px 0 0 0;
                background: rgba(9, 9, 11, 0.5);
                z-index: 1035;
            }
            .admin-main { padding: 18px 14px; }
        }

        @media (max-width: 640px) {
            .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
            .hide-mobile { display: none; }
        }
    </style>
</head>
<body class="admin-layout">
    <header class="admin-header">
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline btn-sm admin-mobile-toggle" id="metisMobileToggle" aria-label="Toggle Menu">
                <i class="bi bi-list fs-5"></i>
            </button>
            <a href="{{ route('admin.dashboard') }}" class="admin-brand" aria-label="Dashboard">
                @if(!empty($site['logo_path']))
                    <img src="{{ asset($site['logo_path']) }}" alt="Logo" style="height:34px; background:#ffffff; padding:2px 6px; border-radius:6px;">
                @else
                    <span class="badge bg-primary text-white">T</span>
                @endif
            </a>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline btn-sm" id="metisThemeToggle" title="Toggle Dark/Light Mode">
                <i class="bi bi-moon-stars" id="metisThemeIcon"></i>
            </button>
            <a href="{{ route('home') }}" target="_blank" class="btn btn-outline btn-sm">
                <i class="bi bi-box-arrow-up-right"></i> <span class="hide-mobile">View Site</span>
            </a>
            <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> <span class="hide-mobile">Logout</span>
                </button>
            </form>
        </div>
    </header>

    <div class="sidebar-backdrop" id="metisSidebarBackdrop"></div>

    <div class="admin-wrapper">
        <aside class="admin-sidebar" id="admin-sidebar">
            <div class="sidebar-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('admin.settings.edit') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-sliders"></i><span>Site Settings &amp; SEO</span>
            </a>
            <a href="{{ route('admin.profile.edit') }}" class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i><span>My Profile</span>
            </a>

            <div class="sidebar-label">Conference</div>
            <a href="{{ route('admin.events.index') }}" class="nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i><span>Events</span>
            </a>
            <a href="{{ route('admin.speakers.index') }}" class="nav-link {{ request()->routeIs('admin.speakers.*') ? 'active' : '' }}">
                <i class="bi bi-mic"></i><span>Speakers</span>
            </a>
            <a href="{{ route('admin.sessions.index') }}" class="nav-link {{ request()->routeIs('admin.sessions.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i><span>Agenda &amp; Sessions</span>
            </a>
            <a href="{{ route('admin.sponsors.index') }}" class="nav-link {{ request()->routeIs('admin.sponsors.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i><span>Sponsors &amp; Logos</span>
            </a>
            <a href="{{ route('admin.gallery.index') }}" class="nav-link {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
                <i class="bi bi-images"></i><span>Event Gallery</span>
            </a>
            <a href="{{ route('admin.videos.index') }}" class="nav-link {{ request()->routeIs('admin.videos.*') ? 'active' : '' }}">
                <i class="bi bi-play-btn"></i><span>Event Videos</span>
            </a>
            <a href="{{ route('admin.awards.index') }}" class="nav-link {{ request()->routeIs('admin.awards.*') ? 'active' : '' }}">
                <i class="bi bi-trophy"></i><span>TOT Awards</span>
            </a>

            <div class="sidebar-label">Submissions &amp; Comms</div>
            <a href="{{ route('admin.registrations.index') }}" class="nav-link {{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}">
                <i class="bi bi-person-check"></i><span>Registrations</span>
            </a>
            <a href="{{ route('admin.inquiries.index') }}" class="nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i><span>Support &amp; Inquiries</span>
            </a>
            <a href="{{ route('admin.broadcast.index') }}" class="nav-link {{ request()->routeIs('admin.broadcast.*') ? 'active' : '' }}">
                <i class="bi bi-megaphone"></i><span>Broadcast Email</span>
            </a>
        </aside>

        <main class="admin-main">
            <div class="page-head">
                <h1>@yield('page_title', 'Dashboard')</h1>
            </div>

            @if(session('success'))
                <div class="alert-success"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert-error">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        (function() {
            const root = document.documentElement;
            const saved = localStorage.getItem('metis-theme') || 'light';
            root.setAttribute('data-bs-theme', saved);

            const btn = document.getElementById('metisThemeToggle');
            const icon = document.getElementById('metisThemeIcon');
            function syncIcon(theme) {
                if (!icon) return;
                icon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
            }
            syncIcon(saved);

            if (btn) {
                btn.addEventListener('click', function() {
                    const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                    root.setAttribute('data-bs-theme', next);
                    localStorage.setItem('metis-theme', next);
                    syncIcon(next);
                });
            }

            const mobileToggle = document.getElementById('metisMobileToggle');
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('metisSidebarBackdrop');
            function closeSidebar() {
                sidebar?.classList.remove('open');
                backdrop?.classList.remove('open');
            }
            mobileToggle?.addEventListener('click', function() {
                sidebar?.classList.toggle('open');
                backdrop?.classList.toggle('open');
            });
            backdrop?.addEventListener('click', closeSidebar);
        })();
    </script>
</body>
</html>
