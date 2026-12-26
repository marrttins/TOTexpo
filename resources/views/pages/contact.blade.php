@extends('layouts.app')

@section('title', 'Contact Secretariat | TOTEXPO 2026')

@section('content')
    <section class="page-banner">
        <div class="container">
            <span class="eyebrow">Get in Touch</span>
            <h1 class="section-title">Contact <span>TOTEXPO Secretariat</span></h1>
            <p class="section-desc" style="max-width:720px;">
                Request the 2026 Sponsorship &amp; Exhibition Deck, submit award nominations, or connect with our press and partnerships desk.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container grid-2" style="align-items:start;">
            <div class="card" style="padding:32px;">
                @if(session('contact_success'))
                    <div class="alert-success">
                        {{ session('contact_success') }}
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

                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="name">Your Name *</label>
                        <input class="form-control" type="text" id="name" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="grid-2" style="gap:14px;">
                        <div class="form-group">
                            <label class="form-label" for="email">Email Address *</label>
                            <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="phone">Phone Number</label>
                            <input class="form-control" type="text" id="phone" name="phone" value="{{ old('phone') }}">
                        </div>
                    </div>

                    <div class="grid-2" style="gap:14px;">
                        <div class="form-group">
                            <label class="form-label" for="organization">Organization</label>
                            <input class="form-control" type="text" id="organization" name="organization" value="{{ old('organization') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="inquiry_type">Inquiry Type *</label>
                            <select class="form-control" id="inquiry_type" name="inquiry_type" required>
                                <option value="general" {{ old('inquiry_type', $selectedType) === 'general' ? 'selected' : '' }}>General Inquiry</option>
                                <option value="sponsorship" {{ old('inquiry_type', $selectedType) === 'sponsorship' ? 'selected' : '' }}>Sponsorship Deck</option>
                                <option value="exhibition" {{ old('inquiry_type', $selectedType) === 'exhibition' ? 'selected' : '' }}>Exhibition Stand</option>
                                <option value="speaking" {{ old('inquiry_type', $selectedType) === 'speaking' ? 'selected' : '' }}>Speaking / Panelist</option>
                                <option value="awards" {{ old('inquiry_type', $selectedType) === 'awards' ? 'selected' : '' }}>TOT Awards Nomination</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="message">Message *</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required placeholder="Tell us how we can collaborate at TOTEXPO 2027">{{ old('message') }}</textarea>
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

                    <button type="submit" class="btn-primary" style="width:100%;">Send Message</button>
                </form>
            </div>

            <div style="display:flex; flex-direction:column; gap:20px;">
                <div class="card" style="padding:28px;">
                    <h3 style="margin:0 0 12px; color:var(--tot-orange);">Direct Channels</h3>
                    <p style="color:var(--tot-muted); margin:0 0 10px;"><strong>Secretariat Email:</strong> <a href="mailto:{{ $site['support_email'] ?? 'Info@totexpo.com.ng' }}" style="color:var(--tot-blue); text-decoration:underline;">{{ $site['support_email'] ?? 'Info@totexpo.com.ng' }}</a></p>
                    <p style="color:var(--tot-muted); margin:0 0 10px;"><strong>Phone:</strong> {{ $site['support_phone'] ?? '+234 800 TOT EXPO' }}</p>
                    <p style="color:var(--tot-muted); margin:0 0 10px;"><strong>Project Coordinator:</strong> {{ $site['convener_name'] ?? 'Don Pedro Aganbi' }}</p>
                    <p style="color:var(--tot-muted); margin:0;"><strong>Venue:</strong> {{ $site['support_address'] ?? 'Oriental Hotel, Lekki, Lagos, Nigeria' }}</p>
                </div>

                @if(!empty($site['contact_banner_path']))
                <div class="card" style="padding:28px;">
                    <img src="{{ asset($site['contact_banner_path']) }}" alt="TOTEXPO 2026" style="width:100%; border-radius:12px; margin-bottom:16px;">
                    <p style="color:var(--tot-muted); font-size:14px; margin:0;">
                        Join Nigeria's most influential technology leaders on {{ $site['event_date'] ?? 'July 17, 2026' }} for {{ $site['tagline'] ?? "Quantum Shift: Shaping Nigeria's Digital Future" }}.
                    </p>
                </div>
                @endif
            </div>
        </div>
    </section>
@endsection
