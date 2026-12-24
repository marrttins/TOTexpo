@extends('layouts.app')

@section('title', 'About TOTEXPO 2026 | Titans of Tech Conference & Expo')

@section('content')
    <section class="page-banner">
        <div class="container">
            <span class="eyebrow">About the Conference</span>
            <h1 class="section-title">About <span>Titans of Tech</span> Conference &amp; Expo</h1>
            <p class="section-desc" style="max-width:760px;">
                West Africa's premier platform uniting technology builders, telecom operators, regulators, policymakers, and enterprise decision-makers to chart the course for Africa's digital future.
            </p>
        </div>
    </section>

    <!-- STORY & IMPACT -->
    <section class="section">
        <div class="container grid-2" style="align-items:center;">
            <div>
                <span class="eyebrow">{{ $site['event_edition'] ?? '2026 Theme: Quantum Shift' }}</span>
                <h2 class="section-title">{{ $site['hero_title_highlight'] ?? 'Quantum Shift:' }} <span>{{ $site['hero_title_rest'] ?? "Shaping Nigeria's Digital Future" }}</span></h2>
                <p style="color:var(--tot-muted); margin-bottom:16px;">
                    The <strong>Titans of Tech Conference &amp; Expo (TOTCE)</strong> is one of Africa's most influential technology, telecommunications, and digital economy gatherings. Each year, it marks a decisive forum where Nigeria and the broader African ecosystem move from incremental growth to coordinated, system-wide digital transformation.
                </p>
                <p style="color:var(--tot-muted); margin-bottom:24px;">
                    Established to create a dynamic arena for influential ICT leaders to exchange ideas, showcase cutting-edge innovations, and shape forward-looking tech policy, TOTEXPO 2026 convenes ministers, regulatory agency heads (NCC, NITDA, NIMC, NDPC), global infrastructure providers, and high-growth founders at <strong>{{ $site['event_venue'] ?? 'Oriental Hotel, Lekki, Lagos' }}</strong>.
                </p>
                <div class="grid-3" style="gap:14px;">
                    <div class="card" style="padding:18px; text-align:center;">
                        <div style="font-size:28px; font-weight:800; color:var(--tot-orange);">1,500+</div>
                        <div style="font-size:12px; color:var(--tot-muted);">Delegates &amp; C-Suite</div>
                    </div>
                    <div class="card" style="padding:18px; text-align:center;">
                        <div style="font-size:28px; font-weight:800; color:var(--tot-orange);">{{ $speakersCount }}+</div>
                        <div style="font-size:12px; color:var(--tot-muted);">Keynotes &amp; Panelists</div>
                    </div>
                    <div class="card" style="padding:18px; text-align:center;">
                        <div style="font-size:28px; font-weight:800; color:var(--tot-orange);">{{ $sponsorsCount }}+</div>
                        <div style="font-size:12px; color:var(--tot-muted);">Sponsors &amp; Partners</div>
                    </div>
                </div>
            </div>

            @if(!empty($site['about_hero_path']))
            <div>
                <img src="{{ asset($site['about_hero_path']) }}" alt="Titans of Tech Conference Hall" style="width:100%; border-radius:18px; border:1px solid var(--tot-border);">
            </div>
            @endif
        </div>
    </section>

    <!-- MISSION & CORE PILLARS -->
    <section class="section section-alt">
        <div class="container">
            <div class="section-header center">
                <span class="eyebrow">Our Mandate</span>
                <h2 class="section-title">Why <span>Titans of Tech</span> Matters</h2>
                <p class="section-desc">Bridging public-sector policy, carrier-grade infrastructure, and private-sector innovation.</p>
            </div>
            <div class="grid-3">
                <div class="card" style="padding:28px;">
                    <h3 style="color:var(--tot-orange); margin:0 0 10px;">Policy &amp; Regulation</h3>
                    <p style="color:var(--tot-muted); font-size:14px; margin:0;">Direct dialogue between the Federal Ministry of Communications, NCC, NITDA, NIMC, NDPC, and telecom &amp; tech operators.</p>
                </div>
                <div class="card" style="padding:28px;">
                    <h3 style="color:var(--tot-orange); margin:0 0 10px;">Interactive Tech Expo</h3>
                    <p style="color:var(--tot-muted); font-size:14px; margin:0;">Hands-on exhibition booths featuring AI solutions, cloud infrastructure, fibre connectivity, smart devices, and enterprise cybersecurity.</p>
                </div>
                <div class="card" style="padding:28px;">
                    <h3 style="color:var(--tot-orange); margin:0 0 10px;">TOT Africa Awards</h3>
                    <p style="color:var(--tot-muted); font-size:14px; margin:0;">Often called the "Tech Industry Grammys," the evening gala honors pioneers, state governments, and organizations driving Africa's digital transformation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CONVENER & WHO ATTENDS -->
    <section class="section">
        <div class="container grid-2" style="align-items:stretch;">
            <div class="card" style="padding:32px; display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <div style="display:flex; align-items:center; gap:14px; margin-bottom:18px;">
                        @if(!empty($site['techtv_logo_path']))
                            <img src="{{ asset($site['techtv_logo_path']) }}" alt="TechTV Network" style="height:52px; border-radius:8px;">
                        @endif
                        <div>
                            <div style="font-size:12px; color:var(--tot-orange); font-weight:700; text-transform:uppercase;">Convener &amp; Producer</div>
                            <div style="font-size:19px; font-weight:800;">{{ $site['convener_name'] ?? 'Don Pedro Aganbi • TechTV Global Network' }}</div>
                        </div>
                    </div>
                    <p style="color:var(--tot-muted); font-size:15px; margin-bottom:16px;">
                        Produced by <strong>TechTV Network / Technology Africa</strong> under the leadership of veteran tech broadcaster and analyst <strong>Don Pedro Aganbi</strong>, TOTEXPO has built a multi-decade track record of spotlighting Africa's digital champions and catalyzing high-impact industry partnerships.
                    </p>
                </div>
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <a href="{{ route('speakers') }}" class="btn-outline btn-sm">Meet the Speakers</a>
                    <a href="{{ route('gallery') }}" class="btn-outline btn-sm">View Event Gallery</a>
                </div>
            </div>

            <div class="card" style="padding:32px;">
                <span class="eyebrow">Audience Profile</span>
                <h3 style="margin:0 0 14px; font-size:22px;">Who Attends TOTEXPO</h3>
                <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:12px; color:var(--tot-muted); font-size:14px;">
                    <li><strong style="color:var(--tot-blue);">&bull; Policymakers &amp; Regulators:</strong> Federal &amp; State ICT Ministries, NCC, NITDA, NIMC, NDPC.</li>
                    <li><strong style="color:var(--tot-blue);">&bull; Telecom &amp; Infrastructure Leaders:</strong> MNOs, FibreCos, Data Centers, and ISP executives.</li>
                    <li><strong style="color:var(--tot-blue);">&bull; Enterprise CIOs &amp; CISOs:</strong> Banking, Fintech, Energy, and Public-Sector technology chiefs.</li>
                    <li><strong style="color:var(--tot-blue);">&bull; AI &amp; Emerging Tech Builders:</strong> Startup founders, software engineers, and venture investors.</li>
                    <li><strong style="color:var(--tot-blue);">&bull; Media &amp; Ecosystem Advocates:</strong> Broadcast networks, industry associations, and STEM leaders.</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section section-alt" style="text-align:center;">
        <div class="container" style="max-width:740px;">
            <span class="eyebrow">{{ $site['event_date'] ?? 'July 17, 2026' }} &bull; {{ $site['event_venue'] ?? 'Oriental Hotel, Lagos' }}</span>
            <h2 class="section-title">Ready to Join <span>TOTEXPO 2026</span>?</h2>
            <p class="section-desc" style="margin-bottom:26px;">
                Reserve your delegate pass, book an exhibition stand, or request the 2026 sponsorship deck.
            </p>
            <div style="display:flex; justify-content:center; gap:14px; flex-wrap:wrap;">
                <a href="{{ route('register') }}" class="btn-primary">Register Now</a>
                <a href="{{ route('expo') }}" class="btn-outline">Explore Expo &amp; Sponsors</a>
                <a href="{{ route('contact') }}" class="btn-outline">Contact Secretariat</a>
            </div>
        </div>
    </section>
@endsection
