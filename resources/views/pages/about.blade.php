@extends('layouts.app')

@section('title', 'About Titans of Tech | TOTEXPO 2027')

@section('content')
    <section class="page-banner">
        <div class="container">
            <span class="eyebrow">About Titans of Tech</span>
            <h1 class="section-title">ABOUT TITANS OF TECH</h1>
            <p class="section-desc" style="max-width:760px;">
                The Gateway to the Global Technology Future.
            </p>
        </div>
    </section>

    <!-- STORY & IMPACT -->
    <section class="section">
        <div class="container grid-2" style="align-items:start; gap:40px;">
            <div>
                <span class="eyebrow">Over Two Decades of Impact</span>
                <h2 class="section-title" style="font-size:30px;">The Gateway to the Global Technology Future.</h2>

                <div style="display:flex; flex-direction:column; gap:14px; color:var(--tot-muted); font-size:15.5px; line-height:1.75; margin-bottom:26px;">
                    <p style="margin:0;">
                        For over two decades, Titans of Tech has remained a distinguished platform for recognising, celebrating and advancing technology innovation, leadership and enterprise in Nigeria and across Africa.
                    </p>
                    <p style="margin:0;">
                        Established to honour the pioneers, innovators, institutions and organisations leveraging technology to transform businesses, empower societies and shape the digital economy, Titans of Tech has evolved into a prominent industry platform at the intersection of technology, business, policy and innovation.
                    </p>
                    <p style="margin:0;">
                        Through the Titans of Tech Conference &amp; Expo (TOTCE) and the Titans of Tech Africa Awards, the platform brings together technology leaders, policymakers, investors, entrepreneurs, telecommunications operators, innovators and enterprise executives to exchange ideas, showcase emerging technologies, explore investment opportunities and foster strategic partnerships.
                    </p>
                    <p style="margin:0;">
                        With a legacy spanning more than two decades and successive editions of industry engagement and recognition, Titans of Tech has consistently provided a platform for celebrating excellence, amplifying innovation and spotlighting the people and institutions shaping the future of technology.
                    </p>
                    <p style="margin:0;">
                        As the global digital economy continues to evolve, Titans of Tech is expanding its vision beyond national boundaries, strengthening international collaboration and connecting global technology ecosystems with Africa&rsquo;s growing digital opportunities.
                    </p>
                    <p style="margin:0;">
                        Today, Titans of Tech stands as more than an annual conference or awards event. It is an evolving technology institution committed to advancing innovation, facilitating industry connections, promoting investment and recognising the transformative power of technology.
                    </p>
                    <p style="margin:0; font-weight:700; color:var(--tot-blue);">
                        Our vision is global. Our roots are African. Our impact is for the future.
                    </p>
                    <p style="margin:0; font-weight:800; color:var(--tot-orange);">
                        Titans of Tech &mdash; The Gateway to the Global Technology Future.
                    </p>
                </div>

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
                <h2 class="section-title">Why Titans of Tech Matters</h2>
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
                    <p style="color:var(--tot-muted); font-size:14px; margin:0;">Now in its 23rd edition, honoring pioneers, state governments, and organizations driving Africa's digital transformation.</p>
                </div>
            </div>
        </div>
    </section>

    @include('partials.why-totexpo')

    <!-- PROJECT COORDINATOR & WHO ATTENDS -->
    <section class="section">
        <div class="container grid-2" style="align-items:stretch;">
            <div class="card" style="padding:32px; display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <div style="display:flex; align-items:center; gap:14px; margin-bottom:18px;">
                        @if(!empty($site['techtv_logo_path']))
                            <img src="{{ asset($site['techtv_logo_path']) }}" alt="TechTV Network" style="height:52px; border-radius:8px;">
                        @endif
                        <div>
                            <div style="font-size:12px; color:var(--tot-orange); font-weight:700; text-transform:uppercase;">Project Coordinator</div>
                            <div style="font-size:19px; font-weight:800; color:var(--tot-blue);">{{ $site['convener_name'] ?? 'Don Pedro Aganbi' }}</div>
                        </div>
                    </div>
                    <p style="color:var(--tot-muted); font-size:15px; margin-bottom:16px;">
                        Coordinated by <strong>Don Pedro Aganbi</strong>, Titans of Tech has built a multi-decade track record of spotlighting Africa's digital champions and catalyzing high-impact global industry partnerships.
                    </p>
                </div>
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <a href="{{ route('speakers') }}" class="btn-outline btn-sm">Meet the Speakers</a>
                    <a href="{{ route('gallery') }}" class="btn-outline btn-sm">View Event Gallery</a>
                </div>
            </div>

            <div class="card" style="padding:32px;">
                <span class="eyebrow">Audience Profile</span>
                <h3 style="margin:0 0 14px; font-size:22px; color:var(--tot-blue);">Who Attends TOTEXPO</h3>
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
            <span class="eyebrow">{{ $site['event_date'] ?? 'July 23, 2027' }} &bull; {{ $site['event_venue'] ?? 'Oriental Hotel, Lekki, Lagos' }}</span>
            <h2 class="section-title">Ready to Join TOTEXPO 2027?</h2>
            <p class="section-desc" style="margin-bottom:26px;">
                Reserve your delegate pass, book an exhibition stand, or download the 2027 Prospectus.
            </p>
            <div style="display:flex; justify-content:center; gap:14px; flex-wrap:wrap;">
                <a href="{{ route('register') }}" class="btn-primary">Register Now</a>
                <a href="{{ route('expo') }}" class="btn-outline">Explore Expo &amp; Sponsors</a>
                <a href="{{ route('contact') }}" class="btn-outline">Contact Secretariat</a>
            </div>
        </div>
    </section>
@endsection
