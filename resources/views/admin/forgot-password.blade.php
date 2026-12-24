@extends('admin.auth-layout')

@section('title', 'Forgot Password')

@section('auth_content')
    <div class="mb-4 text-center">
        <h1 class="h4 fw-bold mb-1">Forgot password?</h1>
        <p class="small mb-0" style="color:var(--metis-muted);">Enter your admin email and we will send you a password reset link.</p>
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

    <form method="POST" action="{{ route('admin.password.email') }}">
        @csrf
        <div class="mb-4">
            <label class="form-label" for="email">Admin Email address</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@totexpo.com.ng">
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">Send Password Reset Link</button>
    </form>

    <div class="text-center">
        <a href="{{ route('admin.login') }}" class="small text-decoration-none" style="color:var(--metis-accent); font-weight:600;">
            &larr; Back to Sign in
        </a>
    </div>
@endsection
