@extends('layouts.app')

@section('title', 'Expo & Sponsors | TOTEXPO 2027')

@push('styles')
<style>
    .expo-banner-wrap {
        overflow: hidden;
        border-radius: 16px;
        border: 1px solid var(--tot-border);
        box-shadow: 0 16px 36px rgba(10, 37, 88, 0.12);
        animation: expoFloat 6s ease-in-out infinite;
    }
    .expo-banner-wrap img {
        width: 100%;
        display: block;
        transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .expo-banner-wrap:hover img {
        transform: scale(1.05);
    }
    @keyframes expoFloat {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-6px); }
    }

    .expo-sponsor-anim {
        opacity: 0;
        transform: translateY(20px) scale(0.96);
        transition: opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.25s ease,
                    box-shadow 0.25s ease;
    }
    .expo-sponsor-anim.is-visible {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    .expo-sponsor-anim img {
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .expo-sponsor-anim:hover {
        transform: translateY(-5px) scale(1.02);
        border-color: var(--tot-orange) !important;
        box-shadow: 0 14px 28px rgba(10, 37, 88, 0.12) !important;
    }
    .expo-sponsor-anim:hover img {
        transform: scale(1.09);
    }
</style>
@endpush

@section('content')
    <section class="page-banner">
        <div class="container">
            <span class="eyebrow">TOTCE 2027 &bull; {{ $site['event_date'] ?? 'July 23, 2027' }}</span>
            <h1 class="section-title">Interactive Tech Expo &amp; Sponsors</h1>
            <p class="section-desc" style="max-width:740px;">
                Position your brand at the center of Nigeria's digital sovereignty agenda. Showcase AI, cloud, fibre connectivity, cybersecurity, and fintech solutions to 1,500+ decision-makers.
            </p>
            <div style="display:flex; gap:14px; flex-wrap:wrap; margin-top:26px;">
                <a href="{{ route('register', ['tier' => 'exhibitor']) }}" class="btn-primary">Book an Expo Stand</a>
                <a href="{{ asset('docs/TOTEXPO-Prospectus.pdf') }}" target="_blank" rel="noopener" class="btn-outline">Download Prospectus</a>
                <a href="{{ route('contact', ['type' => 'sponsorship']) }}" class="btn-outline">Request Sponsorship Deck</a>
            </div>
        </div>
    </section>

    <!-- EXPO OVERVIEW & SHOWCASE -->
    <section class="section">
        <div class="container grid-2" style="align-items:center; gap:40px;">
            <div>
                <span class="eyebrow">Exhibition Arena &bull; 9:00 AM &ndash; 4:00 PM</span>
                <h2 class="section-title" style="font-size:32px;">Showcase Your Technology to Africa's Digital Leaders</h2>
                <p style="color:var(--tot-muted); font-size:15.5px; line-height:1.7; margin-bottom:22px;">
                    The TOTEXPO Exhibition Arena at <strong>{{ $site['event_venue'] ?? 'Oriental Hotel, Lekki, Lagos' }}</strong> connects solution providers directly with Federal &amp; State policymakers, telecom operators, enterprise CIOs, CISOs, and institutional investors.
                </p>
                <div class="grid-3" style="gap:14px;">
                    <div class="card" style="padding:18px; text-align:center;">
                        <div style="font-family:'Montserrat',sans-serif; font-size:24px; font-weight:900; color:var(--tot-blue);">1,500+</div>
                        <div style="font-size:12px; color:var(--tot-muted); font-weight:600;">Target Visitors</div>
                    </div>
                    <div class="card" style="padding:18px; text-align:center;">
                        <div style="font-family:'Montserrat',sans-serif; font-size:24px; font-weight:900; color:var(--tot-orange);">B2B / B2G</div>
                        <div style="font-size:12px; color:var(--tot-muted); font-weight:600;">Deal Access</div>
                    </div>
                    <div class="card" style="padding:18px; text-align:center;">
                        <div style="font-family:'Montserrat',sans-serif; font-size:24px; font-weight:900; color:var(--tot-blue);">Live</div>
                        <div style="font-size:12px; color:var(--tot-muted); font-weight:600;">Product Demos</div>
                    </div>
                </div>
            </div>

            @if(!empty($site['expo_banner_path']))
                <div class="expo-banner-wrap">
                    <img src="{{ asset($site['expo_banner_path']) }}" alt="TOTEXPO Exhibition Arena">
                </div>
            @endif
        </div>
    </section>

    <!-- EXHIBITION & SPONSORSHIP PACKAGES -->
    <section class="section section-alt">
        <div class="container">
            <div class="section-header center">
                <span class="eyebrow">Exhibit &amp; Partner</span>
                <h2 class="section-title">Exhibition &amp; Sponsorship Opportunities</h2>
                <p class="section-desc">Choose a stand or sponsorship tier tailored to your brand visibility and lead-generation goals.</p>
            </div>

            <div class="grid-3">
                <div class="card" style="padding:28px; display:flex; flex-direction:column; justify-content:space-between;">
                    <div>
                        <div style="font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:0.08em; color:var(--tot-orange); margin-bottom:8px;">Exhibitor Tier</div>
                        <h3 style="margin:0 0 10px; font-size:21px; color:var(--tot-blue);">Standard Expo Booth (3x3m)</h3>
                        <p style="color:var(--tot-muted); font-size:14px; margin-bottom:16px;">Ideal for tech startups, SaaS providers, and hardware innovators launching products.</p>
                        <ul style="list-style:none; padding:0; margin:0 0 22px; display:flex; flex-direction:column; gap:8px; font-size:14px; color:var(--tot-text);">
                            <li><span style="color:var(--tot-orange); font-weight:800; margin-right:6px;">&#10003;</span> Fitted 3x3m exhibition booth</li>
                            <li><span style="color:var(--tot-orange); font-weight:800; margin-right:6px;">&#10003;</span> High-speed Wi-Fi &amp; dedicated power</li>
                            <li><span style="color:var(--tot-orange); font-weight:800; margin-right:6px;">&#10003;</span> 2 Exhibitor delegate passes</li>
                            <li><span style="color:var(--tot-orange); font-weight:800; margin-right:6px;">&#10003;</span> Brand listing on TOTEXPO portal</li>
                        </ul>
                    </div>
                    <a href="{{ route('register', ['tier' => 'exhibitor']) }}" class="btn-outline btn-sm" style="width:100%;">Book Standard Booth</a>
                </div>

                <div class="card" style="padding:28px; background:linear-gradient(155deg, #07193D 0%, #1D4ED8 100%); color:#FFFFFF; display:flex; flex-direction:column; justify-content:space-between;">
                    <div>
                        <div style="font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:0.08em; color:#FACC15; margin-bottom:8px;">Most Popular</div>
                        <h3 style="margin:0 0 10px; font-size:21px; color:#FFFFFF;">Executive Pavilion (6x3m)</h3>
                        <p style="color:#DBEAFE; font-size:14px; margin-bottom:16px;">Prime high-traffic corner pavilion built for enterprise demos and B2B meetings.</p>
                        <ul style="list-style:none; padding:0; margin:0 0 22px; display:flex; flex-direction:column; gap:8px; font-size:14px; color:#FFFFFF;">
                            <li><span style="color:#FACC15; font-weight:800; margin-right:6px;">&#10003;</span> Custom 6x3m corner pavilion space</li>
                            <li><span style="color:#FACC15; font-weight:800; margin-right:6px;">&#10003;</span> Dedicated live product demo slot</li>
                            <li><span style="color:#FACC15; font-weight:800; margin-right:6px;">&#10003;</span> 5 Executive VIP &amp; Gala passes</li>
                            <li><span style="color:#FACC15; font-weight:800; margin-right:6px;">&#10003;</span> TechTV media interview spotlight</li>
                        </ul>
                    </div>
                    <a href="{{ route('register', ['tier' => 'exhibitor']) }}" class="btn-primary btn-sm" style="width:100%;">Reserve Pavilion</a>
                </div>

                <div class="card" style="padding:28px; display:flex; flex-direction:column; justify-content:space-between;">
                    <div>
                        <div style="font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:0.08em; color:var(--tot-orange); margin-bottom:8px;">Strategic Partner</div>
                        <h3 style="margin:0 0 10px; font-size:21px; color:var(--tot-blue);">Headline &amp; Platinum Sponsor</h3>
                        <p style="color:var(--tot-muted); font-size:14px; margin-bottom:16px;">Maximum brand authority across the Main Conference and 23rd TOT Africa Awards Gala.</p>
                        <ul style="list-style:none; padding:0; margin:0 0 22px; display:flex; flex-direction:column; gap:8px; font-size:14px; color:var(--tot-text);">
                            <li><span style="color:var(--tot-orange); font-weight:800; margin-right:6px;">&#10003;</span> Plenary keynote or panel speaking slot</li>
                            <li><span style="color:var(--tot-orange); font-weight:800; margin-right:6px;">&#10003;</span> TOT Africa Awards Gala co-branding</li>
                            <li><span style="color:var(--tot-orange); font-weight:800; margin-right:6px;">&#10003;</span> Full-page feature in 2027 Prospectus</li>
                            <li><span style="color:var(--tot-orange); font-weight:800; margin-right:6px;">&#10003;</span> VIP corporate table at Awards Gala</li>
                        </ul>
                    </div>
                    <a href="{{ route('contact', ['type' => 'sponsorship']) }}" class="btn-outline btn-sm" style="width:100%;">Request Sponsorship Deck</a>
                </div>
            </div>
        </div>
    </section>

    <!-- EXHIBITION ZONES -->
    <section class="section">
        <div class="container">
            <div class="section-header center">
                <span class="eyebrow">Featured Zones</span>
                <h2 class="section-title">What You Will Experience at the Expo</h2>
            </div>
            <div class="grid-4">
                <div class="card" style="padding:24px;">
                    <h3 style="color:var(--tot-blue); margin:0 0 8px; font-size:17px;">AI &amp; Sovereign Cloud</h3>
                    <p style="color:var(--tot-muted); font-size:14px; margin:0;">Local data centres, sovereign compute, and enterprise AI automation platforms.</p>
                </div>
                <div class="card" style="padding:24px;">
                    <h3 style="color:var(--tot-blue); margin:0 0 8px; font-size:17px;">Fibre, 5G &amp; Telecoms</h3>
                    <p style="color:var(--tot-muted); font-size:14px; margin:0;">Next-gen broadband networks, satellite backhaul, and smart tower energy.</p>
                </div>
                <div class="card" style="padding:24px;">
                    <h3 style="color:var(--tot-blue); margin:0 0 8px; font-size:17px;">Cybersecurity &amp; Trust</h3>
                    <p style="color:var(--tot-muted); font-size:14px; margin:0;">Zero-trust security, national digital identity, and data protection tools.</p>
                </div>
                <div class="card" style="padding:24px;">
                    <h3 style="color:var(--tot-blue); margin:0 0 8px; font-size:17px;">Fintech &amp; Smart Devices</h3>
                    <p style="color:var(--tot-muted); font-size:14px; margin:0;">Programmable payment rails, open banking APIs, and consumer hardware.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SPONSORS & PARTNERS DIRECTORY -->
    <section class="section section-alt">
        <div class="container">
            <div class="section-header center">
                <span class="eyebrow">Our Ecosystem</span>
                <h2 class="section-title">Sponsors &amp; Industry Partners</h2>
                <p class="section-desc">Organizations powering Nigeria's technology, telecommunications, and digital economy transformation.</p>
            </div>

            @foreach(['headline' => 'Headline & Regulatory Partners', 'platinum' => 'Platinum Sponsors', 'gold' => 'Gold Sponsors', 'partner' => 'Ecosystem & Innovation Partners', 'media' => 'Media Partners'] as $tierKey => $tierTitle)
                @if(isset($sponsorsByTier[$tierKey]) && $sponsorsByTier[$tierKey]->count())
                    <div style="margin-bottom:44px;">
                        <h3 style="font-family:'Montserrat',sans-serif; font-size:18px; font-weight:800; text-transform:uppercase; letter-spacing:0.04em; margin:0 0 18px; color:var(--tot-blue); border-left:4px solid var(--tot-orange); padding-left:12px;">
                            {{ $tierTitle }}
                        </h3>
                        <div class="grid-4" style="gap:18px;">
                            @foreach($sponsorsByTier[$tierKey] as $sponsor)
                                <a href="{{ $sponsor->website_url && $sponsor->website_url !== '#' ? $sponsor->website_url : route('contact', ['type' => 'sponsorship']) }}"
                                   @if($sponsor->website_url && $sponsor->website_url !== '#') target="_blank" rel="noopener" @endif
                                   class="sponsor-card expo-sponsor-anim"
                                   style="border:1px solid #E2E8F0; box-shadow:0 4px 12px rgba(10,37,88,0.05);"
                                   title="{{ $sponsor->name }}">
                                    <img src="{{ asset($sponsor->logo_path) }}" alt="{{ $sponsor->name }}">
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </section>

    <!-- FINAL CTA -->
    <section class="section" style="background:linear-gradient(135deg, #07193D 0%, #1D4ED8 100%); color:#FFFFFF; text-align:center;">
        <div class="container" style="max-width:740px;">
            <span class="eyebrow" style="background:#FACC15; border-color:#FACC15; color:#07193D;">Become a Partner</span>
            <h2 class="section-title" style="color:#FFFFFF;">Ready to Exhibit or Sponsor at TOTCE 2027?</h2>
            <p style="color:#DBEAFE; font-size:16px; margin:0 0 28px;">
                Connect with our partnerships desk to secure prime floor space or custom sponsorship packages.
            </p>
            <div style="display:flex; justify-content:center; gap:14px; flex-wrap:wrap;">
                <a href="{{ route('register', ['tier' => 'exhibitor']) }}" class="btn-primary">Book a Stand</a>
                <a href="{{ route('contact', ['type' => 'sponsorship']) }}" class="btn-outline" style="color:#FFFFFF; border-color:#FFFFFF;">Contact Partnerships</a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function() {
        const cards = document.querySelectorAll('.expo-sponsor-anim');
        if (!cards.length) return;

        cards.forEach((card, idx) => {
            card.style.transitionDelay = Math.min((idx % 8) * 55, 385) + 'ms';
        });

        if (!('IntersectionObserver' in window)) {
            cards.forEach(c => c.classList.add('is-visible'));
            return;
        }

        const obs = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });

        cards.forEach(c => obs.observe(c));
    })();
</script>
@endpush
