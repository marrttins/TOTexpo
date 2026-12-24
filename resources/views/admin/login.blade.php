@extends('admin.auth-layout')

@section('title', 'Admin Sign In')

@section('auth_content')
    <div class="mb-4 text-center">
        <h1 class="h4 fw-bold mb-1">Sign in</h1>
        <p class="small mb-0" style="color:var(--metis-muted);">Enter your administrator credentials to continue.</p>
    </div>

    @if(session('status'))
        <div class="alert alert-success py-2 px-3 small" role="alert">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger py-2 px-3 small" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', 'admin@totexpo.com.ng') }}" required autofocus autocomplete="username">
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label mb-0" for="password">Password</label>
                <a href="{{ route('admin.password.request') }}" class="small text-decoration-none" style="color:var(--metis-accent); font-weight:600;">Forgot password?</a>
            </div>
            <div class="auth-password-wrap">
                <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                <button type="button" class="auth-eye-btn" onclick="togglePwd('password', this)" aria-label="Show or hide password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="remember" name="remember">
            <label class="form-check-label small" for="remember" style="color:var(--metis-muted);">Keep me signed in</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Sign in to Dashboard</button>
    </form>
@endsection

@push('scripts')
<script>
    function togglePwd(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        if (!input) return;
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        if (icon) icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    }
</script>
@endpush
