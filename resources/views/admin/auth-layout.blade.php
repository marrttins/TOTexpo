<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | {{ $site['meta_title'] ?? 'TOTEXPO' }}</title>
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
        :root, [data-bs-theme="light"] {
            --bs-body-bg: #fafafa;
            --bs-body-color: #18181b;
            --metis-bg: #fafafa;
            --metis-surface: #ffffff;
            --metis-subtle: #f4f4f5;
            --metis-border: #e4e4e7;
            --metis-text: #18181b;
            --metis-muted: #71717a;
            --metis-accent: #2563eb;
            --metis-accent-soft: rgba(37, 99, 235, 0.12);
        }
        [data-bs-theme="dark"] {
            --bs-body-bg: #09090b;
            --bs-body-color: #fafafa;
            --metis-bg: #09090b;
            --metis-surface: #18181b;
            --metis-subtle: #27272a;
            --metis-border: #27272a;
            --metis-text: #fafafa;
            --metis-muted: #a1a1aa;
            --metis-accent: #3b82f6;
            --metis-accent-soft: rgba(59, 130, 246, 0.18);
            color-scheme: dark;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--metis-bg);
            color: var(--metis-text);
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        .auth-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 24px;
            border-bottom: 1px solid var(--metis-border);
            background: var(--metis-surface);
            gap: 12px;
        }
        .auth-brand {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }
        .auth-brand img {
            height: 38px;
            width: auto;
            border-radius: 6px;
            background: #ffffff;
            padding: 2px 6px;
        }
        .auth-body {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .auth-card {
            width: 100%;
            max-width: 430px;
            background: var(--metis-surface);
            border: 1px solid var(--metis-border);
            border-radius: 14px;
            padding: 32px;
        }
        .auth-card-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            border: 1px solid var(--metis-border);
            border-radius: 10px;
            padding: 8px 14px;
            margin-bottom: 20px;
        }
        .auth-card-logo img {
            height: 44px;
            width: auto;
            object-fit: contain;
        }
        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--metis-text);
        }
        .form-control {
            background: var(--metis-surface);
            border: 1px solid var(--metis-border);
            color: var(--metis-text);
            padding: 10px 12px;
            font-size: 14px;
            border-radius: 8px;
        }
        .form-control:focus {
            background: var(--metis-surface);
            color: var(--metis-text);
            border-color: var(--metis-accent);
            box-shadow: 0 0 0 3px var(--metis-accent-soft);
        }
        .btn-primary {
            background: var(--metis-accent);
            border-color: var(--metis-accent);
            padding: 11px 16px;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-primary:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
        }
        .auth-password-wrap {
            position: relative;
        }
        .auth-password-wrap .form-control {
            padding-right: 42px;
        }
        .auth-eye-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--metis-muted);
            padding: 4px 6px;
            cursor: pointer;
        }
        @media (max-width: 480px) {
            .auth-topbar { padding: 12px 16px; }
            .auth-card { padding: 24px 18px; border-radius: 12px; }
            .hide-xs { display: none; }
        }
    </style>
</head>
<body>
    @php($logoSrc = !empty($site['logo_path']) ? $site['logo_path'] : 'images/logos/totce-logo.png')
    <div class="auth-topbar">
        <a class="auth-brand" href="{{ route('home') }}" aria-label="TOTEXPO Home">
            <img src="{{ asset($logoSrc) }}" alt="TOTEXPO Logo">
        </a>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" id="authThemeToggle" aria-label="Toggle theme">
                <i class="bi bi-moon-stars" id="authThemeIcon"></i>
            </button>
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> <span class="hide-xs">Back to Website</span>
            </a>
        </div>
    </div>

    <div class="auth-body">
        <div class="auth-card">
            <div class="text-center">
                <div class="auth-card-logo">
                    <img src="{{ asset($logoSrc) }}" alt="TOTEXPO Logo">
                </div>
            </div>

            @yield('auth_content')
        </div>
    </div>

    <script>
        (function() {
            const root = document.documentElement;
            const icon = document.getElementById('authThemeIcon');
            function sync(t) {
                if (icon) icon.className = t === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
            }
            sync(root.getAttribute('data-bs-theme') || 'light');
            document.getElementById('authThemeToggle')?.addEventListener('click', function() {
                const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-bs-theme', next);
                localStorage.setItem('metis-theme', next);
                sync(next);
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
