@extends('admin.auth-layout')

@section('title', 'Reset Password')

@section('auth_content')
    <div class="mb-4 text-center">
        <h1 class="h4 fw-bold mb-1">Reset password</h1>
        <p class="small mb-0" style="color:var(--metis-muted);">Choose a new password for your admin account.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger py-2 px-3 small" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label class="form-label" for="email">Email address</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $email) }}" required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">New Password</label>
            <input type="password" class="form-control" id="password" name="password" required minlength="8" autocomplete="new-password">
        </div>

        <div class="mb-4">
            <label class="form-label" for="password_confirmation">Confirm New Password</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-primary w-100">Reset Password</button>
    </form>
@endsection
