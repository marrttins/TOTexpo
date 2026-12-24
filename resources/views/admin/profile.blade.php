@extends('admin.layout')

@section('title', 'Admin Profile')
@section('page_title', 'My Profile & Security')

@section('content')
    <div class="grid-2" style="align-items:start;">
        <div class="card">
            <h5 class="fw-bold mb-1">Profile Information</h5>
            <p class="small text-secondary mb-4">Update your administrator name, email address, and phone number.</p>

            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="name">Full Name *</label>
                    <input class="form-control" type="text" id="name" name="name" value="{{ old('name', $admin->name) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address *</label>
                    <input class="form-control" type="email" id="email" name="email" value="{{ old('email', $admin->email) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input class="form-control" type="text" id="phone" name="phone" value="{{ old('phone', $admin->phone) }}" placeholder="+234 800 000 0000">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check2-circle"></i> Save Profile
                </button>
            </form>
        </div>

        <div class="card">
            <h5 class="fw-bold mb-1">Change Password</h5>
            <p class="small text-secondary mb-4">Use a strong password with at least 8 characters.</p>

            <form method="POST" action="{{ route('admin.profile.password') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="current_password">Current Password *</label>
                    <input class="form-control" type="password" id="current_password" name="current_password" required autocomplete="current-password">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">New Password *</label>
                    <input class="form-control" type="password" id="password" name="password" required minlength="8" autocomplete="new-password">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirm New Password *</label>
                    <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-shield-lock"></i> Update Password
                </button>
            </form>
        </div>
    </div>
@endsection
