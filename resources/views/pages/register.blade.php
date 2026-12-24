@extends('layouts.app')

@section('title', 'Register | TOTEXPO 2027')

@push('styles')
<style>
    .reg-tier-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 24px;
    }
    .reg-tier-pill {
        padding: 9px 16px;
        border-radius: 999px;
        border: 1px solid #CBD5E1;
        background: #FFFFFF;
        color: var(--tot-blue);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .reg-tier-pill:hover {
        border-color: var(--tot-orange);
        color: var(--tot-orange);
    }
    .reg-tier-pill.active {
        background: var(--tot-blue);
        border-color: var(--tot-blue);
        color: #FFFFFF;
    }
    .reg-grid {
        display: grid;
        grid-template-columns: 1.25fr 0.75fr;
        gap: 32px;
        align-items: start;
    }
    @media (max-width: 900px) {
        .reg-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <section class="page-banner">
        <div class="container">
            <span class="eyebrow">TOTCE 2027 &bull; {{ $site['event_date'] ?? 'July 23, 2027' }}</span>
            <h1 class="section-title">Delegate &amp; Exhibitor Registration</h1>
            <p class="section-desc" style="max-width:740px;">
                Reserve your pass for Titans of Tech Conference &amp; Expo 2027 (Theme: {{ $site['tagline'] ?? 'DIGITAL SOVEREIGNTY' }}), book an exhibition stand, or secure a seat at the 23rd TOT Africa Awards Gala.
            </p>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="reg-tier-pills" id="tierPills">
                @foreach([
                    'delegate' => 'Conference Delegate',
                    'vip' => 'Executive VIP',
                    'exhibitor' => 'Exhibitor Stand',
                    'sponsor' => 'Corporate Sponsor',
                    'awards_gala' => 'Awards Gala Seat',
                ] as $tierKey => $tierLabel)
                    <button type="button"
                            class="reg-tier-pill {{ old('ticket_type', $selectedTier) === $tierKey ? 'active' : '' }}"
                            data-tier="{{ $tierKey }}"
                            onclick="selectTier('{{ $tierKey }}')">
                        {{ $tierLabel }}
                    </button>
                @endforeach
            </div>

            <div class="reg-grid">
                <div class="card" style="padding:36px;">
                    @if(session('registration_success'))
                        @php($reg = session('registration_success'))
                        @php($refCode = data_get($reg, 'reference_code'))
                        <div class="alert-success">
                            <h3 style="margin:0 0 8px; color:#065f46;">Registration Confirmed!</h3>
                            <p style="margin:0 0 8px;">Thank you, <strong>{{ data_get($reg, 'full_name') }}</strong> ({{ data_get($reg, 'organization') }}). A confirmation email with your gate pass has been sent.</p>
                            <p style="margin:0 0 14px;">Reference Code: <strong>{{ $refCode }}</strong> &bull; Category: <strong>{{ strtoupper(str_replace('_', ' ', (string) data_get($reg, 'ticket_type'))) }}</strong></p>
                            @if($refCode)
                                <div style="background:#ffffff; border:1px solid #a7f3d0; border-radius:10px; padding:14px; text-align:center; margin-bottom:12px;">
                                    <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:#065f46; margin-bottom:8px;">Entrance Gate Pass Barcode</div>
                                    <div style="display:inline-block;">{!! \App\Services\BarcodeGenerator::svg($refCode, 56) !!}</div>
                                </div>
                                <a href="{{ route('gate-pass.show', $refCode) }}" target="_blank" class="btn-primary btn-sm">Open Printable Gate Pass</a>
                            @endif
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert-error">
                            <ul style="margin:0; padding-left:18px;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <h2 style="margin:0 0 6px; font-size:22px; color:var(--tot-blue);">Attendee &amp; Organization Details</h2>
                    <p style="margin:0 0 24px; font-size:14px; color:var(--tot-muted);">Complete the form below to receive your instant confirmation code.</p>

                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="full_name">Full Name *</label>
                            <input class="form-control" type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required placeholder="e.g. Adebayo Ogunlesi">
                        </div>

                        <div class="grid-2" style="gap:16px;">
                            <div class="form-group">
                                <label class="form-label" for="email">Work Email *</label>
                                <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="name@company.com">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="phone">Phone Number *</label>
                                <input class="form-control" type="text" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="+234 800 000 0000">
                            </div>
                        </div>

                        <div class="grid-2" style="gap:16px;">
                            <div class="form-group">
                                <label class="form-label" for="organization">Organization / Company *</label>
                                <input class="form-control" type="text" id="organization" name="organization" value="{{ old('organization') }}" required placeholder="Company or Institution">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="job_title">Job Title / Role</label>
                                <input class="form-control" type="text" id="job_title" name="job_title" value="{{ old('job_title') }}" placeholder="e.g. CTO, Head of Policy">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="ticket_type">Registration Category *</label>
                            <select class="form-control" id="ticket_type" name="ticket_type" required onchange="syncTierUI(this.value)">
                                <option value="delegate" {{ old('ticket_type', $selectedTier) === 'delegate' ? 'selected' : '' }}>Conference Delegate Pass</option>
                                <option value="vip" {{ old('ticket_type', $selectedTier) === 'vip' ? 'selected' : '' }}>Executive VIP Pass (Includes Lounge &amp; Gala)</option>
                                <option value="exhibitor" {{ old('ticket_type', $selectedTier) === 'exhibitor' ? 'selected' : '' }}>Exhibitor Stand Booking</option>
                                <option value="sponsor" {{ old('ticket_type', $selectedTier) === 'sponsor' ? 'selected' : '' }}>Corporate Sponsor Inquiry</option>
                                <option value="awards_gala" {{ old('ticket_type', $selectedTier) === 'awards_gala' ? 'selected' : '' }}>TOT Africa Awards Gala Seat</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="notes">Additional Notes (Optional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Booth size preference (3x3m or 6x3m), team size, or special requirements">{{ old('notes') }}</textarea>
                        </div>

                        <!-- Anti-bot Honeypot -->
                        <div style="position:absolute; left:-9999px; width:1px; height:1px; overflow:hidden;" aria-hidden="true">
                            <label for="company_website">Company Website</label>
                            <input type="text" id="company_website" name="company_website" tabindex="-1" autocomplete="off">
                        </div>

                        <!-- Security Math CAPTCHA -->
                        <div class="form-group" style="background:#F4F7FC; border:1px solid #CBD5E1; border-radius:10px; padding:16px;">
                            <label class="form-label" for="captcha" style="margin-bottom:8px;">Security Check: What is {{ $captchaQuestion }}? *</label>
                            <input class="form-control" type="number" id="captcha" name="captcha" required placeholder="Enter the sum" autocomplete="off" style="max-width:220px;">
                        </div>

                        <button type="submit" class="btn-primary" style="width:100%;">Complete Registration</button>
                    </form>
                </div>

                <div style="display:flex; flex-direction:column; gap:20px;">
                    <div class="card" style="padding:26px; background:linear-gradient(155deg, #07193D 0%, #1D4ED8 100%); color:#FFFFFF; border:1px solid #0A2558;">
                        <div style="font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:0.08em; color:#FACC15; margin-bottom:6px;">Selected Package</div>
                        <h3 id="tierTitle" style="margin:0 0 10px; font-size:20px; color:#FFFFFF;">Exhibitor Stand Booking</h3>
                        <p id="tierDesc" style="margin:0 0 14px; font-size:14px; color:#DBEAFE; line-height:1.6;">
                            Showcase your technology in the Oriental Hotel Exhibition Arena with 3x3m or 6x3m pavilion options, high-speed internet, and exhibitor passes.
                        </p>
                        <ul id="tierPerks" style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:8px; font-size:13px; color:#FFFFFF;"></ul>
                    </div>

                    <div class="card" style="padding:26px;">
                        <h3 style="margin:0 0 12px; font-size:18px; color:var(--tot-blue);">TOTCE 2027 Event Details</h3>
                        <div style="display:flex; flex-direction:column; gap:8px; font-size:14px; color:var(--tot-muted);">
                            <div><strong style="color:var(--tot-blue);">Date:</strong> {{ $site['event_date'] ?? 'July 23, 2027' }}</div>
                            <div><strong style="color:var(--tot-blue);">Morning Session:</strong> 9:00 AM &ndash; 4:00 PM</div>
                            <div><strong style="color:var(--tot-blue);">Awards Gala:</strong> 6:00 PM &ndash; 8:00 PM (23rd Edition)</div>
                            <div><strong style="color:var(--tot-blue);">Venue:</strong> {{ $site['support_address'] ?? 'Oriental Hotel, Lekki, Lagos, Nigeria' }}</div>
                        </div>
                    </div>

                    <div class="card" style="padding:26px;">
                        <h3 style="margin:0 0 10px; font-size:18px; color:var(--tot-blue);">Need a Custom Pavilion or Prospectus?</h3>
                        <p style="color:var(--tot-muted); font-size:14px; margin:0 0 16px;">
                            Download the official TOTCE 2027 Prospectus or speak directly with our partnerships desk.
                        </p>
                        <div style="display:flex; flex-direction:column; gap:10px;">
                            <a href="{{ asset('docs/TOTEXPO-Prospectus.pdf') }}" target="_blank" rel="noopener" class="btn-primary btn-sm" style="width:100%;">Download Prospectus (PDF)</a>
                            <a href="{{ route('contact', ['type' => 'sponsorship']) }}" class="btn-outline btn-sm" style="width:100%;">Contact Partnerships Team</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    const tierInfo = {
        delegate: {
            title: 'Conference Delegate Pass',
            desc: 'Full access to all Morning Session keynotes, panels, Fireside Chat, Women in Tech Forum, and the Exhibition Arena.',
            perks: ['Access to all plenary & breakout sessions', 'Interactive Tech Expo floor entry', 'Digital certificate & delegate kit']
        },
        vip: {
            title: 'Executive VIP Pass',
            desc: 'Priority seating, VIP Executive Lounge access, and full evening entry to the 23rd Titans of Tech Africa Awards Gala.',
            perks: ['Front-row plenary & fireside seating', 'VIP networking lounge & luncheon', '23rd TOT Africa Awards Gala access']
        },
        exhibitor: {
            title: 'Exhibitor Stand Booking',
            desc: 'Showcase your technology in the Oriental Hotel Exhibition Arena with 3x3m or 6x3m pavilion options and direct B2B/B2G lead access.',
            perks: ['Custom 3x3m or 6x3m booth space', 'High-speed Wi-Fi & dedicated power', 'Exhibitor passes & portal listing']
        },
        sponsor: {
            title: 'Corporate Sponsor Inquiry',
            desc: 'Lead the Digital Sovereignty conversation with keynote visibility, brand dominance, and Awards Gala co-branding.',
            perks: ['Plenary speaking & panel placement', 'TOT Africa Awards Gala recognition', 'Full-page 2027 Prospectus feature']
        },
        awards_gala: {
            title: 'TOT Africa Awards Gala Seat',
            desc: 'Join industry pioneers, icons, and C-suite leaders for the 23rd edition of Nigeria’s Tech Industry Grammy (6:00 PM – 8:00 PM).',
            perks: ['Red carpet & corporate networking', 'Gala dinner & live entertainment', 'Awards presentation & honours']
        }
    };

    function syncTierUI(tier) {
        const info = tierInfo[tier] || tierInfo.delegate;
        document.getElementById('tierTitle').textContent = info.title;
        document.getElementById('tierDesc').textContent = info.desc;
        document.getElementById('tierPerks').innerHTML = info.perks
            .map(p => '<li><span style="color:#FACC15; font-weight:800; margin-right:6px;">&#10003;</span>' + p + '</li>')
            .join('');

        document.querySelectorAll('.reg-tier-pill').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.tier === tier);
        });
    }

    function selectTier(tier) {
        const select = document.getElementById('ticket_type');
        select.value = tier;
        syncTierUI(tier);
    }

    syncTierUI(document.getElementById('ticket_type').value);
</script>
@endpush
