@extends('admin.layout')
@section('title', 'Broadcast Email')
@section('page_title', 'Bulk Broadcast Email')

@section('content')
    <div class="grid-2" style="align-items:start;">
        <div class="card">
            <h5 class="fw-bold mb-1">Compose Broadcast Email</h5>
            <p class="small text-secondary mb-4">Send announcements, schedule updates, or invitations to registered attendees and contacts.</p>

            <form method="POST" action="{{ route('admin.broadcast.send') }}" onsubmit="return confirm('Send this broadcast email to the selected audience?')">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="audience">Target Audience *</label>
                    <select class="form-control" id="audience" name="audience" required>
                        <option value="all" {{ old('audience') === 'all' ? 'selected' : '' }}>All Contacts (Registrations + Inquiries)</option>
                        <option value="registrations" {{ old('audience') === 'registrations' ? 'selected' : '' }}>All Registered Attendees ({{ $counts['registrations'] }} unique emails)</option>
                        <option value="inquiries" {{ old('audience') === 'inquiries' ? 'selected' : '' }}>All Contact Inquiries ({{ $counts['inquiries'] }} unique emails)</option>
                        <option value="delegate" {{ old('audience') === 'delegate' ? 'selected' : '' }}>Conference Delegates Only</option>
                        <option value="vip" {{ old('audience') === 'vip' ? 'selected' : '' }}>Executive VIPs Only</option>
                        <option value="exhibitor" {{ old('audience') === 'exhibitor' ? 'selected' : '' }}>Exhibitors Only</option>
                        <option value="sponsor" {{ old('audience') === 'sponsor' ? 'selected' : '' }}>Sponsors Only</option>
                        <option value="awards_gala" {{ old('audience') === 'awards_gala' ? 'selected' : '' }}>Awards Gala Guests Only</option>
                        <option value="custom" {{ old('audience') === 'custom' ? 'selected' : '' }}>Custom Email List Only</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="custom_emails">Additional / Custom Emails (Optional)</label>
                    <input class="form-control" type="text" id="custom_emails" name="custom_emails" value="{{ old('custom_emails') }}" placeholder="e.g. 9jabaymall@gmail.com, partner@company.com">
                    <div class="small text-secondary mt-1">Comma-separated emails to include (or send exclusively when "Custom Email List Only" is selected).</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="subject">Email Subject *</label>
                    <input class="form-control" type="text" id="subject" name="subject" value="{{ old('subject') }}" required placeholder="e.g. TOTEXPO 2027 Schedule & Gate Pass Reminder">
                </div>

                <div class="form-group">
                    <label class="form-label" for="message">Message Body *</label>
                    <textarea class="form-control" id="message" name="message" rows="7" required placeholder="Write your announcement here...">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-send"></i> Send Broadcast Email
                </button>
            </form>
        </div>

        <div class="card">
            <h5 class="fw-bold mb-3">Audience Summary</h5>
            <div class="grid-2 mb-3">
                <div style="background:var(--metis-subtle); border:1px solid var(--metis-border); border-radius:10px; padding:16px;">
                    <div class="small text-secondary fw-semibold text-uppercase">Unique Registrations</div>
                    <div class="fs-3 fw-bold">{{ $counts['registrations'] }}</div>
                </div>
                <div style="background:var(--metis-subtle); border:1px solid var(--metis-border); border-radius:10px; padding:16px;">
                    <div class="small text-secondary fw-semibold text-uppercase">Unique Inquiries</div>
                    <div class="fs-3 fw-bold">{{ $counts['inquiries'] }}</div>
                </div>
            </div>
            <p class="small text-secondary mb-0">
                Duplicate email addresses are automatically deduplicated before sending. Emails use your configured Laravel mailer in <code>.env</code>.
            </p>
        </div>
    </div>
@endsection
