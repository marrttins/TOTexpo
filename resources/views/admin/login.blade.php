<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In | TOTEXPO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #fafafa;
            color: #18181b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .auth-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 28px;
            border-bottom: 1px solid #e4e4e7;
            background: #ffffff;
        }
        .auth-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #18181b;
            font-weight: 700;
            font-size: 17px;
        }
        .auth-brand img { height: 32px; border-radius: 6px; }
        .auth-body {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 14px;
            padding: 32px;
        }
        .form-label { font-size: 13px; font-weight: 600; color: #3f3f46; }
        .form-control { border-color: #d4d4d8; padding: 10px 12px; font-size: 14px; }
        .form-control:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12); }
        .btn-primary { background: #2563eb; border-color: #2563eb; padding: 10px 16px; font-weight: 600; }
        .btn-primary:hover { background: #1d4ed8; border-color: #1d4ed8; }
    </style>
</head>
<body>
    <div class="auth-topbar">
        <a class="auth-brand" href="{{ route('home') }}">
            @if(!empty($site['logo_path']))
                <img src="{{ asset($site['logo_path']) }}" alt="TOTEXPO">
            @endif
            <span>TOTEXPO Admin</span>
        </a>
        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Website
        </a>
    </div>

    <div class="auth-body">
        <div class="auth-card">
            <div class="mb-4">
                <h1 class="h4 fw-bold mb-1">Sign in</h1>
                <p class="text-secondary small mb-0">Use your admin credentials to access the TOTEXPO dashboard.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 px-3 small" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', 'admin@totexpo.com.ng') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                    <label class="form-check-label small text-secondary" for="remember">Keep me signed in</label>
                </div>

                <button type="submit" class="btn btn-primary w-100">Sign in to Dashboard</button>
            </form>
        </div>
    </div>
</body>
</html>
