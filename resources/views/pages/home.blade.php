@extends('layouts.app')

@section('title', $site['meta_title'] ?? 'Titans of Tech Conference & Expo 2027 | Digital Sovereignty')

@push('structured_data')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Event',
            'name' => 'Titans of Tech Conference & Expo 2027',
            'description' => $site['meta_description'] ?? 'Titans of Tech Conference & Expo 2027 (TOTCE 2027) — Theme: Digital Sovereignty. Bringing together builders, telecom operators, policymakers, investors, and enterprise leaders in Lagos, Nigeria.',
            'startDate' => '2027-07-23T09:00:00+01:00',
            'endDate' => '2027-07-23T20:00:00+01:00',
            'eventStatus' => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'location' => [
                '@type' => 'Place',
                'name' => 'Oriental Hotel, Lekki',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => '3 Lekki - Epe Expressway, Victoria Island / Lekki',
                    'addressLocality' => 'Lagos',
                    'addressCountry' => 'NG',
                ],
            ],
            'organizer' => [
                '@type' => 'Organization',
                'name' => 'Titans of Tech Conference & Expo',
                'url' => url('/'),
            ],
            'url' => url('/'),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'When and where is Titans of Tech Conference & Expo 2027 taking place?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Titans of Tech Conference & Expo 2027 (TOTCE 2027) takes place on July 23, 2027 at Oriental Hotel, Lekki, Lagos, Nigeria, featuring a Morning Session (9:00 AM - 4:00 PM) and the Titans of Tech Africa Awards & Gala in the evening (6:00 PM - 8:00 PM).',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'What is the theme of TOTEXPO 2027?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'The theme for Titans of Tech Conference & Expo 2027 is Digital Sovereignty, focusing on digital infrastructure, data ownership, AI economy, broadband connectivity, cybersecurity, and digital trust across Nigeria and Africa.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'What flagship events are part of Titans of Tech Conference & Expo 2027?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Flagship events include the Executive Fireside Chat, Women in Technology & Digital Inclusion Forum, NextGen Leaders Roundtable, and the 23rd edition of the Titans of Tech Africa Awards & Gala (TOTA).',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'How can I register, exhibit, or apply to speak at TOTEXPO 2027?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'You can register as a delegate, VIP, sponsor, or exhibitor via the registration page at ' . route('register') . ', or apply to speak via ' . route('speakers') . '.',
                    ],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@push('styles')
    <style>
        /* Brand Palette: White, Blue, Yellow, Orange */
        :root {
            --tp-navy: #0A2558;
            --tp-navy-dark: #07193D;
            --tp-orange: #F97316;
            --tp-yellow: #FACC15;
            --tp-teal: #FACC15;
            --tp-blue: #1D4ED8;
            --tp-light: #F4F7FC;
            --tp-ink: #0F172A;
            --tp-slate: #475569;
        }

        .tp-hero {
            position: relative;
            min-height: 640px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
            background: #07193D;
            color: #fff;
            padding: 96px 0 72px;
            border-bottom: 4px solid var(--tp-yellow);
        }

        @if(!empty($site['hero_banner_path']))
        .tp-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("{{ asset($site['hero_banner_path']) }}") center top/cover no-repeat;
            filter: grayscale(100%) contrast(1.1);
            z-index: 0;
        }
        @endif

        .tp-hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(122deg, rgba(7, 25, 61, 0.78) 0%, rgba(10, 37, 88, 0.68) 60%, rgba(249, 115, 22, 0.72) 60.2%, rgba(250, 204, 21, 0.42) 100%);
            z-index: 1;
        }

        .tp-hero .container {
            position: relative;
            z-index: 2;
        }

        .tp-mid-banner {
            max-width: 980px;
            margin: 0 auto;
        }

        .tp-constellation-wrap {
            position: relative;
            display: inline-block;
            padding: 10px 18px;
            margin: 6px auto 12px;
        }

        .tp-constellation-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            opacity: 0.72;
        }

        .tp-hero-title {
            position: relative;
            z-index: 1;
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(30px, 5.4vw, 64px);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            margin: 0;
            color: #ffffff;
            text-shadow: 0 6px 24px rgba(0, 0, 0, 0.55);
        }

        .tp-hero-title span {
            color: #ffffff;
            display: block;
        }

        .tp-hero-sub {
            font-size: clamp(15px, 1.55vw, 17px);
            color: #F1F5F9;
            max-width: 820px;
            margin: 14px auto 0;
            font-weight: 400;
            line-height: 1.7;
        }

        .tp-banner-tagline {
            display: inline-block;
            line-height: 1.4;
            background: #F97316;
            border: 2px solid #FACC15;
            border-radius: 24px;
            margin-top: 30px;
            padding: 11px 36px;
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            box-shadow: 0 10px 25px rgba(249, 115, 22, 0.35);
        }

        .tp-hero-actions {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 28px;
        }

        .tp-btn-prospectus {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 60px;
            padding: 12px 26px;
            font-size: 15px;
            font-weight: 700;
            border: 2px solid #FACC15;
            background: transparent;
            color: #FACC15;
            transition: all 0.25s ease;
        }

        .tp-btn-prospectus:hover {
            background: #FACC15;
            color: #07193D;
            transform: translateY(-2px);
        }

        .tp-btn-register {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 60px;
            padding: 12px 28px;
            font-size: 15px;
            font-weight: 700;
            border: 2px solid #F97316;
            background: #F97316;
            color: #FFFFFF;
            transition: all 0.25s ease;
        }

        .tp-btn-register:hover {
            background: #FACC15;
            border-color: #FACC15;
            color: #07193D;
            transform: translateY(-2px);
        }

        .tp-btn-speak {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 60px;
            padding: 12px 26px;
            font-size: 15px;
            font-weight: 700;
            border: 2px solid #FFFFFF;
            background: transparent;
            color: #FFFFFF;
            transition: all 0.25s ease;
        }

        .tp-btn-speak:hover {
            background: #FFFFFF;
            border-color: #FFFFFF;
            color: #07193D;
            transform: translateY(-2px);
        }

        .tp-click-next {
            margin-top: 38px;
            animation: tpBounce 2s infinite;
        }

        .tp-click-next a {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #fff;
            opacity: 0.9;
        }

        .tp-click-next a:hover {
            color: #FFD166;
            opacity: 1;
        }

        @keyframes tpBounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(7px);
            }

            60% {
                transform: translateY(3px);
            }
        }

        /* Light Terrapinn Sections */
        .tp-section-light {
            background: #ffffff;
            color: var(--tp-ink);
            padding: 78px 0;
        }

        .tp-section-tint {
            background: var(--tp-light);
            color: var(--tp-ink);
            padding: 78px 0;
            border-top: 1px solid #E5E7EB;
            border-bottom: 1px solid #E5E7EB;
        }

        .tp-section-navy {
            background: linear-gradient(135deg, var(--tp-navy-dark) 0%, var(--tp-navy) 100%);
            color: #fff;
            padding: 78px 0;
        }

        .tp-heading {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(24px, 3.2vw, 36px);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            margin: 0 0 10px;
            color: var(--tp-navy);
        }

        .tp-section-navy .tp-heading {
            color: #fff;
        }

        .tp-sub {
            color: var(--tp-slate);
            font-size: 16px;
            max-width: 680px;
            margin: 0 0 38px;
        }

        .tp-section-navy .tp-sub {
            color: #CBE0E6;
        }

        /* 1. Africa Map + 6 Countries */
        .africa-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 36px;
            align-items: center;
        }

        .country-cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .country-card {
            background: var(--tp-light);
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            padding: 16px 18px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: left;
        }

        .country-card:hover,
        .country-card.active {
            background: #fff;
            border-color: var(--tp-orange);
            box-shadow: 0 10px 24px rgba(0, 60, 77, 0.1);
            transform: translateY(-2px);
        }

        .country-badge {
            display: inline-block;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 3px 8px;
            border-radius: 4px;
            background: var(--tp-navy);
            color: #fff;
            margin-bottom: 6px;
        }

        .country-card.active .country-badge {
            background: var(--tp-orange);
        }

        .africa-map-box {
            background: linear-gradient(160deg, #07193D 0%, #1D4ED8 100%);
            border-radius: 18px;
            padding: 24px;
            color: #fff;
            text-align: center;
            position: relative;
            box-shadow: 0 20px 45px rgba(7, 25, 61, 0.25);
            border: 2px solid var(--tp-yellow);
        }

        .map-pin {
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .map-pin:hover circle.pin-dot {
            r: 9;
        }

        /* 2. Our Industries */
        .industries-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .industry-card {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 24px;
            transition: all 0.25s ease;
        }

        .industry-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(0, 60, 77, 0.1);
        }

        .industry-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: rgba(0, 60, 77, 0.08);
            color: var(--tp-navy);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            margin-bottom: 14px;
        }

        .industry-card:hover .industry-icon {
            background: var(--tp-orange);
            color: #fff;
        }

        /* 3. Our Events */
        .events-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        .event-card {
            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all 0.25s ease;
            color: var(--tp-ink);
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 36px rgba(0, 60, 77, 0.14);
            border-color: var(--tp-orange);
        }

        .event-thumb {
            position: relative;
            height: 200px;
            overflow: hidden;
            background: var(--tp-navy);
        }

        .event-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .event-card:hover .event-thumb img {
            transform: scale(1.06);
        }

        .event-cat {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            color: #fff;
        }

        /* Stats Bar */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 20px;
            margin-top: 32px;
        }

        .stat-box {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 12px;
            padding: 24px 16px;
            text-align: center;
        }

        .stat-num {
            font-family: 'Montserrat', sans-serif;
            font-size: 34px;
            font-weight: 900;
            color: var(--tp-orange);
        }

        .stat-lbl {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #E6F4F7;
            margin-top: 6px;
        }

        /* 4. Animated Sponsors Marquee */
        .marquee-wrap {
            overflow: hidden;
            position: relative;
            padding: 16px 0;
            mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent);
            -webkit-mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent);
        }

        .marquee-track {
            display: flex;
            gap: 22px;
            width: max-content;
            animation: totMarquee 36s linear infinite;
        }

        .marquee-wrap:hover .marquee-track {
            animation-play-state: paused;
        }

        .marquee-item {
            width: 190px;
            height: 98px;
            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .marquee-item:hover {
            border-color: var(--tp-orange);
            transform: translateY(-3px);
        }

        .marquee-item img {
            max-width: 100%;
            max-height: 64px;
            object-fit: contain;
        }

        @keyframes totMarquee {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        /* 5. Speakers Light Cards */
        .tp-speaker-card {
            background: #fff;
            border: 1px solid #E5E7EB;
            border-radius: 14px;
            overflow: hidden;
            transition: all 0.25s ease;
        }

        .tp-speaker-card:hover {
            transform: translateY(-4px);
            border-color: var(--tp-orange);
            box-shadow: 0 16px 32px rgba(0, 60, 77, 0.12);
        }

        /* Section & Card Scroll Motion (Non-Hero) */
        .reveal-section {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.75s cubic-bezier(0.22, 1, 0.36, 1), transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal-section.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-item {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal-section.is-visible .reveal-item {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 992px) {

            .tp-hero-grid,
            .africa-grid {
                grid-template-columns: 1fr;
            }

            .industries-grid,
            .events-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .tp-hero {
                min-height: auto;
                padding: 54px 0 46px;
            }

            .tp-hero-title {
                font-size: clamp(22px, 6.8vw, 38px);
                letter-spacing: 0.1em;
            }

            .tp-banner-tagline {
                font-size: 13px;
                padding: 10px 18px;
                border-radius: 14px;
                margin-top: 22px;
            }

            .tp-section-light,
            .tp-section-tint,
            .tp-section-navy {
                padding: 50px 0;
            }

            .tp-heading {
                font-size: 24px;
            }

            .tp-sub {
                font-size: 15px;
                margin-bottom: 26px;
            }

            .marquee-item {
                width: 148px;
                height: 82px;
                padding: 12px;
            }
        }

        @media (max-width: 640px) {

            .country-cards,
            .industries-grid,
            .events-grid,
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .tp-hero-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .tp-hero-actions a {
                width: 100%;
            }

            .africa-map-box {
                padding: 16px;
            }
        }
    </style>
@endpush

@section('content')
    <!-- HERO SECTION (Terrapinn Diagonal-Split + Constellation Network Style) -->
    <section class="tp-hero">
        <div class="container">
            <div class="tp-mid-banner">
                <div
                    style="display:inline-block; background:#FACC15; color:#07193D; font-family:'Montserrat',sans-serif; font-size:13px; font-weight:800; text-transform:uppercase; letter-spacing:0.12em; padding:8px 22px; border-radius:4px; margin-bottom:12px;">
                    TITANS OF TECH CONFERENCE &amp; EXPO 2027
                </div>

                <div style="font-family:'Montserrat',sans-serif; font-size:clamp(16px, 2vw, 22px); font-weight:700; color:#FACC15; letter-spacing:0.06em; margin-bottom:14px;">
                    The Gateway to the Global Technology Future.
                </div>

                <div style="font-size:12px; font-weight:800; letter-spacing:0.22em; text-transform:uppercase; color:#E2E8F0; margin-bottom:4px;">
                    THEME:
                </div>

                <div class="tp-constellation-wrap">
                    <svg class="tp-constellation-svg" viewBox="0 0 860 150" preserveAspectRatio="none" aria-hidden="true">
                        <polyline points="40,42 150,108 265,34 395,112 520,38 645,108 790,42" fill="none" stroke="rgba(255,255,255,0.65)" stroke-width="1.5"/>
                        <polyline points="150,108 310,115 520,38 690,34" fill="none" stroke="rgba(255,255,255,0.4)" stroke-width="1"/>
                        <circle cx="40" cy="42" r="3" fill="#fff"/>
                        <circle cx="150" cy="108" r="3" fill="#fff"/>
                        <circle cx="265" cy="34" r="3" fill="#fff"/>
                        <circle cx="395" cy="112" r="3" fill="#fff"/>
                        <circle cx="520" cy="38" r="3" fill="#fff"/>
                        <circle cx="645" cy="108" r="3" fill="#fff"/>
                        <circle cx="790" cy="42" r="3" fill="#fff"/>
                    </svg>
                    <h1 class="tp-hero-title">
                        <span>{{ $site['hero_title_highlight'] ?? 'DIGITAL SOVEREIGNTY' }}</span>
                        @if(!empty($site['hero_title_rest']))
                            {{ $site['hero_title_rest'] }}
                        @endif
                    </h1>
                </div>

                <p class="tp-hero-sub">
                    The Titans of Tech Conference &amp; Expo is an established African technology platform bringing together global technology leaders, policymakers, innovators, investors, telecom operators and enterprise executives to explore the future of digital infrastructure, artificial intelligence, cybersecurity, digital finance and technological innovation.
                </p>
                <p class="tp-hero-sub" style="margin-top:12px;">
                    As Africa accelerates its digital transformation, Titans of Tech creates opportunities for strategic partnerships, investment, knowledge exchange and market access, connecting global expertise with Africa's growing digital economy.
                </p>

                <div class="tp-banner-tagline">
                    {{ $site['event_date'] ?? 'July 23, 2027' }} &bull; {{ $site['event_time'] ?? '9:00AM' }} &bull;
                    {{ $site['event_venue'] ?? 'Oriental Hotel, Lekki, Lagos' }}
                </div>

                <div class="tp-hero-actions">
                    <a href="{{ asset('docs/TOTEXPO-Prospectus.pdf') }}" target="_blank" rel="noopener"
                        class="tp-btn-prospectus">Download Prospectus</a>
                    <a href="{{ route('register') }}" class="tp-btn-register">Register</a>
                    <a href="{{ route('contact', ['type' => 'speaking']) }}" class="tp-btn-speak">Apply to Speak</a>
                </div>

                <div class="tp-click-next">
                    <a href="#our-events" title="Explore Our Events">
                        <span>Explore Our Events</span>
                        <span style="font-size:20px; line-height:1;">&#8595;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- PROLOGUE: DIGITAL SOVEREIGNTY -->
    <section class="tp-section-tint reveal-section" id="prologue">
        <div class="container">
            <div class="grid-2" style="gap:40px; align-items:start;">
                <div>
                    <span
                        style="display:inline-block; background:#FACC15; color:#07193D; font-family:'Montserrat',sans-serif; font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:0.1em; padding:5px 14px; border-radius:999px; margin-bottom:14px;">2027
                        Theme Narrative</span>
                    <h2 class="tp-heading" style="margin-bottom:18px;">PROLOGUE:<br> DIGITAL SOVEREIGNTY</h2>

                    <div
                        style="display:flex; flex-direction:column; gap:14px; color:var(--tp-ink); font-size:15.5px; line-height:1.7;">
                        <p style="margin:0;">
                            The world is entering a defining era in which digital infrastructure, data ownership,
                            technological independence and cybersecurity are becoming critical determinants of national
                            prosperity, economic competitiveness and global influence.
                        </p>
                        <p style="margin:0;">
                            From artificial intelligence and cloud computing to data centres, telecommunications
                            infrastructure, digital payments and cybersecurity, the architecture of modern economies is
                            increasingly dependent on the strength, security and resilience of their digital ecosystems.
                        </p>
                        <p style="margin:0;">
                            For Nigeria, the question is no longer whether to participate in the global digital revolution,
                            but how to build the capacity, infrastructure, policies and strategic partnerships required to
                            secure its digital future.
                        </p>
                        <p style="margin:0; font-weight:600; color:var(--tp-navy);">
                            Who owns our data? Where does our critical information reside? How secure and resilient are our
                            digital infrastructures? Are Nigerian enterprises adequately positioned to control, protect and
                            maximise the value of their digital assets?
                        </p>
                        <p style="margin:0;">
                            These are no longer theoretical questions. They are urgent national, economic and business
                            priorities.
                        </p>
                        <p style="margin:0; font-weight:600; color:var(--tp-navy);">
                            It is in line with this that Titans of Tech Conference &amp; Expo 2027 presents an important
                            platform for dialogue, collaboration, innovation and strategic engagement with the theme:
                            &ldquo;Digital Sovereignty.&rdquo;
                        </p>
                    </div>
                </div>

                <div
                    style="background:linear-gradient(155deg, #07193D 0%, #1D4ED8 100%); color:#fff; border-radius:18px; padding:32px; border:2px solid #FACC15; box-shadow:0 20px 45px rgba(7,25,61,0.18);">
                    @if(!empty($site['flier_image_path']))
                        <img src="{{ asset($site['flier_image_path']) }}" alt="TOTEXPO 2027 Flier" style="width:100%; border-radius:12px; margin-bottom:20px; display:block;">
                    @endif
                    <div
                        style="font-size:12px; font-weight:800; letter-spacing:0.1em; text-transform:uppercase; color:#FACC15; margin-bottom:10px;">
                        Urgent National &amp; Business Priorities</div>
                    <h3
                        style="font-family:'Montserrat',sans-serif; font-size:24px; font-weight:800; margin:0 0 18px; color:#fff;">
                        Four Defining Questions for Nigeria &amp; Africa</h3>
                    <ul style="list-style:none; padding:0; margin:0 0 24px; display:flex; flex-direction:column; gap:14px;">
                        <li
                            style="background:rgba(255,255,255,0.1); border-left:4px solid #F97316; padding:12px 14px; border-radius:6px; font-size:14px;">
                            Who owns our data?</li>
                        <li
                            style="background:rgba(255,255,255,0.1); border-left:4px solid #FACC15; padding:12px 14px; border-radius:6px; font-size:14px;">
                            Where does our critical information reside?</li>
                        <li
                            style="background:rgba(255,255,255,0.1); border-left:4px solid #F97316; padding:12px 14px; border-radius:6px; font-size:14px;">
                            How secure and resilient are our digital infrastructures?</li>
                        <li
                            style="background:rgba(255,255,255,0.1); border-left:4px solid #FACC15; padding:12px 14px; border-radius:6px; font-size:14px;">
                            Are Nigerian enterprises positioned to control, protect and maximise the value of their digital
                            assets?</li>
                    </ul>
                    <div style="display:flex; gap:12px; flex-wrap:wrap;">
                        <a href="{{ asset('docs/TOTEXPO-Prospectus.pdf') }}" target="_blank" rel="noopener"
                            class="tp-btn-prospectus" style="padding:10px 20px; font-size:14px;">Download Prospectus</a>
                        <a href="{{ route('register') }}" class="tp-btn-register"
                            style="padding:10px 22px; font-size:14px;">Register Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TOPICS FOR DISCUSSION -->
    <section class="tp-section-light reveal-section" id="topics" style="border-bottom:1px solid #E2E8F0;">
        <div class="container">
            <h2 class="tp-heading">TOPICS FOR DISCUSSION</h2>
            <p class="tp-sub">
                Eight high-impact tracks guiding executive keynotes, regulatory roundtables, and technical forums at Titans
                of Tech Conference &amp; Expo 2027.
            </p>

            <div class="grid-2" style="gap:18px;">
                @php
                    $discussionTopics = [
                        "The Digital Sovereignty Imperative: Who Owns Africa's Digital Future?",
                        "The AI Economy: Who Will Create, Control and Capture the Value?",
                        "Powering Africa's Digital Future: The Data Centre and Energy Equation",
                        "The Future of Connectivity: Fibre, 5G and Next-Generation Networks.",
                        "The Cybersecurity Imperative: Protecting Africa's Digital Economy.",
                        "Women in Technology and Digital Inclusion Forum.",
                        "Digital Government: Building Smarter, More Connected African Economies.",
                        "Cybersecurity, Digital Trust and National Infrastructure Protection.",
                    ];
                @endphp
                @foreach($discussionTopics as $idx => $topic)
                    <div class="industry-card" style="display:flex; align-items:flex-start; gap:16px; padding:22px;">
                        <div
                            style="flex-shrink:0; width:42px; height:42px; border-radius:10px; background:#0A2558; color:#FACC15; font-family:'Montserrat',sans-serif; font-weight:900; font-size:16px; display:flex; align-items:center; justify-content:center;">
                            {{ sprintf('%02d', $idx + 1) }}
                        </div>
                        <div>
                            <div
                                style="font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:0.08em; color:var(--tp-orange); margin-bottom:4px;">
                                Topic {{ $idx + 1 }}</div>
                            <h3 style="margin:0; font-size:17px; line-height:1.35; color:var(--tp-navy);">{{ $topic }}</h3>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.event-structure')

    <!-- 1. TRANSFORMING BUSINESS AROUND AFRICA + 6 AFRICAN COUNTRIES & MAP -->
    <section class="tp-section-light reveal-section" id="africa-footprint">
        <div class="container">
            <h2 class="tp-heading">TRANSFORMING BUSINESS AROUND AFRICA</h2>
            <p class="tp-sub">
                Anchored in Nigeria and connecting Africa's fastest-growing digital economies—uniting regulators, telecom
                operators, and tech pioneers across six strategic markets.
            </p>

            <div class="africa-grid">
                <div class="country-cards">
                    @php
                        $countries = [
                            ['id' => 'nigeria', 'name' => 'Nigeria', 'tag' => 'Host Nation • Flagship', 'city' => 'Lagos (Oriental Hotel)', 'focus' => 'Home of TOTEXPO 2027, NCC, NITDA, NIMC, broadband & AI policy leadership.'],
                            ['id' => 'ghana', 'name' => 'Ghana', 'tag' => 'West Africa Hub', 'city' => 'Accra', 'focus' => 'Cross-border fintech rails, digital trade, and regional telecom peering.'],
                            ['id' => 'kenya', 'name' => 'Kenya', 'tag' => 'East Africa Hub', 'city' => 'Nairobi', 'focus' => 'Mobile money innovation, Silicon Savannah startups, and green data centers.'],
                            ['id' => 'south-africa', 'name' => 'South Africa', 'tag' => 'Southern Africa Hub', 'city' => 'Johannesburg', 'focus' => 'Enterprise cloud, hyperscale connectivity, and cybersecurity resilience.'],
                            ['id' => 'rwanda', 'name' => 'Rwanda', 'tag' => 'Smart Africa Hub', 'city' => 'Kigali', 'focus' => 'AI governance, smart city policy, and digital public infrastructure.'],
                            ['id' => 'egypt', 'name' => 'Egypt', 'tag' => 'North Africa Hub', 'city' => 'Cairo', 'focus' => 'Subsea cable gateways, deep-tech engineering, and venture ecosystems.'],
                        ];
                    @endphp
                    @foreach($countries as $idx => $c)
                        <button type="button" class="country-card {{ $idx === 0 ? 'active' : '' }}"
                            data-country="{{ $c['id'] }}"
                            onclick="selectCountry('{{ $c['id'] }}', '{{ $c['name'] }}', '{{ $c['city'] }}', '{{ addslashes($c['focus']) }}')">
                            <span class="country-badge">{{ $c['tag'] }}</span>
                            <div
                                style="font-family:'Montserrat',sans-serif; font-weight:800; font-size:18px; color:var(--tp-navy);">
                                {{ $c['name'] }}</div>
                            <div style="font-size:12px; font-weight:600; color:var(--tp-orange); margin-bottom:4px;">
                                {{ $c['city'] }}</div>
                            <div style="font-size:13px; color:var(--tp-slate);">{{ $c['focus'] }}</div>
                        </button>
                    @endforeach
                </div>

                <div class="africa-map-box">
                    <div
                        style="font-size:11px; font-weight:800; letter-spacing:0.1em; text-transform:uppercase; color:#FACC15; margin-bottom:8px;">
                        Interactive Africa Footprint</div>
                    <svg viewBox="0 0 420 440"
                        style="width:100%; max-width:340px; height:auto; display:block; margin:0 auto;"
                        aria-label="Map of Africa showing Nigeria, Ghana, Kenya, South Africa, Rwanda, and Egypt">
                        <!-- Stylized Africa Continent Silhouette -->
                        <path
                            d="M122,42 L188,36 L248,54 L288,82 L316,138 L368,162 L354,218 L320,262 L292,318 L256,374 L222,402 L192,390 L176,340 L166,282 L144,238 L94,212 L52,186 L44,132 L74,78 Z"
                            fill="#0A2558" stroke="#FACC15" stroke-width="2.5" stroke-linejoin="round" />
                        <!-- Madagascar -->
                        <path d="M332,296 L350,286 L346,336 L326,344 Z" fill="#0A2558" stroke="#FACC15" stroke-width="2" />

                        <!-- Connection Lines from Nigeria -->
                        <g stroke="rgba(250,204,21,0.55)" stroke-width="1.5" stroke-dasharray="4 4">
                            <line x1="158" y1="186" x2="124" y2="192" />
                            <line x1="158" y1="186" x2="294" y2="218" />
                            <line x1="158" y1="186" x2="232" y2="364" />
                            <line x1="158" y1="186" x2="256" y2="228" />
                            <line x1="158" y1="186" x2="262" y2="74" />
                        </g>

                        <!-- Country Pins -->
                        <g class="map-pin" id="pin-nigeria"
                            onclick="selectCountry('nigeria', 'Nigeria', 'Lagos (Oriental Hotel)', 'Home of TOTEXPO 2027, NCC, NITDA, NIMC, broadband & AI policy leadership.')">
                            <circle cx="158" cy="186" r="14" fill="rgba(249,115,22,0.32)" />
                            <circle class="pin-dot" cx="158" cy="186" r="8" fill="#F97316" stroke="#fff" stroke-width="2" />
                            <text x="158" y="168" fill="#FACC15" font-size="11" font-weight="800"
                                text-anchor="middle">Nigeria</text>
                        </g>
                        <g class="map-pin" id="pin-ghana"
                            onclick="selectCountry('ghana', 'Ghana', 'Accra', 'Cross-border fintech rails, digital trade, and regional telecom peering.')">
                            <circle class="pin-dot" cx="122" cy="192" r="6" fill="#FACC15" stroke="#fff" stroke-width="2" />
                            <text x="95" y="208" fill="#fff" font-size="10" font-weight="700"
                                text-anchor="middle">Ghana</text>
                        </g>
                        <g class="map-pin" id="pin-egypt"
                            onclick="selectCountry('egypt', 'Egypt', 'Cairo', 'Subsea cable gateways, deep-tech engineering, and venture ecosystems.')">
                            <circle class="pin-dot" cx="262" cy="74" r="6" fill="#FACC15" stroke="#fff" stroke-width="2" />
                            <text x="262" y="62" fill="#fff" font-size="10" font-weight="700"
                                text-anchor="middle">Egypt</text>
                        </g>
                        <g class="map-pin" id="pin-rwanda"
                            onclick="selectCountry('rwanda', 'Rwanda', 'Kigali', 'AI governance, smart city policy, and digital public infrastructure.')">
                            <circle class="pin-dot" cx="256" cy="228" r="6" fill="#FACC15" stroke="#fff" stroke-width="2" />
                            <text x="234" y="244" fill="#fff" font-size="10" font-weight="700"
                                text-anchor="middle">Rwanda</text>
                        </g>
                        <g class="map-pin" id="pin-kenya"
                            onclick="selectCountry('kenya', 'Kenya', 'Nairobi', 'Mobile money innovation, Silicon Savannah startups, and green data centers.')">
                            <circle class="pin-dot" cx="294" cy="218" r="6" fill="#FACC15" stroke="#fff" stroke-width="2" />
                            <text x="322" y="220" fill="#fff" font-size="10" font-weight="700">Kenya</text>
                        </g>
                        <g class="map-pin" id="pin-south-africa"
                            onclick="selectCountry('south-africa', 'South Africa', 'Johannesburg', 'Enterprise cloud, hyperscale connectivity, and cybersecurity resilience.')">
                            <circle class="pin-dot" cx="232" cy="364" r="6" fill="#FACC15" stroke="#fff" stroke-width="2" />
                            <text x="232" y="384" fill="#fff" font-size="10" font-weight="700" text-anchor="middle">South
                                Africa</text>
                        </g>
                    </svg>
                    <div id="mapActiveInfo"
                        style="margin-top:14px; background:rgba(255,255,255,0.1); border:1px solid rgba(250,204,21,0.35); border-radius:10px; padding:14px; text-align:left;">
                        <div style="font-weight:800; color:#FACC15; font-size:15px;" id="mapCountryTitle">Nigeria &mdash;
                            Lagos (Oriental Hotel)</div>
                        <div style="font-size:13px; color:#fff; margin-top:4px;" id="mapCountryDesc">Home of TOTEXPO 2027,
                            NCC, NITDA, NIMC, broadband &amp; AI policy leadership.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. OUR INDUSTRIES (Terrapinn Structure Intact, Tailored to TOTEXPO Coverage) -->
    <section class="tp-section-tint reveal-section" id="our-industries">
        <div class="container">
            <h2 class="tp-heading">OUR INDUSTRIES</h2>
            <p class="tp-sub">
                TOTEXPO convenes decision-makers, innovators, and regulators across every sector powering Africa's digital
                transformation.
            </p>

            <div class="industries-grid">
                @php
                    $industries = [
                        [
                            'name' => 'Technology & AI',
                            'desc' => 'Artificial Intelligence, sovereign cloud, enterprise software, and emerging tech ecosystems.',
                            'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/></svg>',
                        ],
                        [
                            'name' => 'Telecoms & Broadband',
                            'desc' => 'Fibre-optic networks, 5G rollout, mobile operators, spectrum policy, and universal connectivity.',
                            'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"/><path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"/><circle cx="12" cy="12" r="2"/><path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"/><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"/></svg>',
                        ],
                        [
                            'name' => 'Finance & Fintech',
                            'desc' => 'Programmable finance, digital banking, payment rails, open banking, and financial inclusion.',
                            'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>',
                        ],
                        [
                            'name' => 'Cybersecurity & Identity',
                            'desc' => 'National digital identity, NDPC data protection, threat intelligence, and cyber resilience.',
                            'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
                        ],
                        [
                            'name' => 'Energy & Smart Infrastructure',
                            'desc' => 'Green data centers, clean energy for telecom towers, and smart city infrastructure.',
                            'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
                        ],
                        [
                            'name' => 'Education & Digital Skills',
                            'desc' => 'EdTech platforms, STEM capacity building, developer pipelines, and workforce readiness.',
                            'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>',
                        ],
                        [
                            'name' => 'Health & BioTech',
                            'desc' => 'Telemedicine, digital health records, AI diagnostics, and connected healthcare delivery.',
                            'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>',
                        ],
                        [
                            'name' => 'Retail & E-Commerce',
                            'desc' => 'Digital commerce, omnichannel payments, supply-chain tech, and SME digitization.',
                            'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
                        ],
                        [
                            'name' => 'Transport & Logistics',
                            'desc' => 'Smart mobility, fleet telemetry, port automation, and digital trade corridors.',
                            'svg' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
                        ],
                    ];
                @endphp
                @foreach($industries as $ind)
                    <div class="industry-card">
                        <div class="industry-icon">{!! $ind['svg'] !!}</div>
                        <h3 style="margin:0 0 8px; font-size:18px; color:var(--tp-navy);">{{ $ind['name'] }}</h3>
                        <p style="margin:0; font-size:14px; color:var(--tp-slate);">{{ $ind['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- WHY TITANS OF TECH? -->
    <section class="tp-section-light reveal-section" id="why-totexpo" style="border-bottom:1px solid #E2E8F0;">
        <div class="container">
            <h2 class="tp-heading">WHY TITANS OF TECH?</h2>
            

            <div class="grid-3" style="gap:20px;">
                @php
                    $whyReasons = [
                        ['num' => '1', 'title' => 'Global Technology Partnerships', 'desc' => 'Connect with international technology companies, industry leaders and strategic partners.'],
                        ['num' => '2', 'title' => "Access to Africa's Digital Economy", 'desc' => "Explore emerging markets, business opportunities and Africa's expanding technology ecosystem."],
                        ['num' => '3', 'title' => 'Strategic Investment Opportunities', 'desc' => 'Discover investment prospects, innovative ventures and opportunities for business expansion.'],
                        ['num' => '4', 'title' => 'Executive Networking', 'desc' => 'Engage with CEOs, policymakers, investors, entrepreneurs and influential industry stakeholders.'],
                        ['num' => '5', 'title' => 'Technology Exhibition & Product Showcase', 'desc' => 'Demonstrate innovations, launch solutions and showcase products to a diverse business audience.'],
                        ['num' => '6', 'title' => 'Policy & Regulatory Engagement', 'desc' => 'Engage with regulators, policymakers and institutional leaders shaping the digital economy.'],
                    ];
                @endphp
                @foreach($whyReasons as $reason)
                    <div class="industry-card" style="padding:24px;">
                        <div style="display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border-radius:8px; background:#0A2558; color:#FACC15; font-family:'Montserrat',sans-serif; font-weight:900; font-size:15px; margin-bottom:14px;">
                            {{ $reason['num'] }}
                        </div>
                        <h3 style="margin:0 0 8px; font-size:18px; color:var(--tp-navy);">{{ $reason['title'] }}</h3>
                        <p style="margin:0; font-size:14px; color:var(--tp-slate); line-height:1.6;">{{ $reason['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. OUR EVENTS (Clickable TOTEXPO Events -> /events/{slug}) -->
    <section class="tp-section-light reveal-section" id="our-events">
        <div class="container">
            <div
                style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:16px; margin-bottom:32px;">
                <div>
                    <h2 class="tp-heading" style="margin-bottom:8px;">OUR EVENTS</h2>
                    <p class="tp-sub" style="margin-bottom:0;">Explore flagship TOTEXPO 2027 summits, forums, and galas.
                        Click any event to view full details.</p>
                </div>
                <a href="{{ route('agenda') }}" class="btn-outline"
                    style="color:var(--tp-navy); border-color:var(--tp-navy);">View Full Agenda</a>
            </div>

            <div class="events-grid">
                @foreach($events as $event)
                    <a href="{{ route('events.show', $event->slug) }}" class="event-card">
                        <div class="event-thumb">
                            <img src="{{ asset($event->image_path) }}" alt="{{ $event->title }}">
                            <span class="event-cat" style="background:{{ $event->accent_color }};">{{ $event->category }}</span>
                        </div>
                        <div style="padding:22px; flex:1; display:flex; flex-direction:column; justify-content:space-between;">
                            <div>
                                <div style="font-size:12px; font-weight:700; color:var(--tp-orange); margin-bottom:6px;">
                                    {{ $event->date_label }} &bull; {{ $event->time_label }}
                                </div>
                                <h3 style="margin:0 0 8px; font-size:20px; color:var(--tp-navy);">{{ $event->title }}</h3>
                                <p style="margin:0 0 16px; font-size:14px; color:var(--tp-slate);">{{ $event->summary }}</p>
                            </div>
                            <div
                                style="font-size:13px; font-weight:700; color:var(--tp-navy); display:flex; justify-content:space-between; align-items:center; border-top:1px solid #F3F4F6; padding-top:12px;">
                                <span>{{ $event->venue }}</span>
                                <span style="color:var(--tp-orange);">View Event &rarr;</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ABOUT US / IMPACT STATS BAR (Animated Count-Up) -->
    <section class="tp-section-navy reveal-section" id="about-stats">
        <div class="container">
            <div style="max-width:760px;">
                <span class="tp-hero-kicker"
                    style="background:#FACC15; color:#07193D; font-weight:800; padding:6px 14px; border-radius:4px; display:inline-block; margin-bottom:14px; font-size:12px; text-transform:uppercase; letter-spacing:0.08em;">About
                    TOTEXPO</span>
                <h2 class="tp-heading">TOTEXPO events inspire and transform business across Africa</h2>
                <p class="tp-sub" style="margin-bottom:0;">
                    Convened by Don Pedro Aganbi &amp; TechTV Global Network, TOTEXPO brings together ministers, regulators,
                    telecom giants, and founders at Oriental Hotel, Lagos.
                </p>
            </div>

            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-num count-up" data-target="{{ \App\Models\Speaker::count() }}" data-suffix="+"
                        style="color:#FACC15;">0+</div>
                    <div class="stat-lbl">SPEAKERS</div>
                </div>
                <div class="stat-box">
                    <div class="stat-num count-up" data-target="{{ $sponsors->count() }}" data-suffix="+"
                        style="color:#F97316;">0+</div>
                    <div class="stat-lbl">SPONSORS</div>
                </div>
                <div class="stat-box">
                    <div class="stat-num count-up" data-target="1500" data-suffix="+" style="color:#FFFFFF;">0+</div>
                    <div class="stat-lbl">ATTENDEES</div>
                </div>
                <div class="stat-box">
                    <div class="stat-num count-up" data-target="{{ $events->count() }}" data-suffix=""
                        style="color:#FACC15;">0</div>
                    <div class="stat-lbl">EVENTS</div>
                </div>
                <div class="stat-box">
                    <div class="stat-num count-up" data-target="6" data-suffix="" style="color:#F97316;">0</div>
                    <div class="stat-lbl">COUNTRIES</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SPONSORS & PARTNERSHIP SECTION WITH ANIMATION -->
    <section class="tp-section-tint reveal-section" id="sponsors">
        <div class="container">
            <div
                style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:16px; margin-bottom:24px;">
                <div>
                    <h2 class="tp-heading" style="margin-bottom:8px;">SPONSORS &amp; PARTNERSHIPS</h2>
                    <p class="tp-sub" style="margin-bottom:0;">Backed by leading telecom operators, regulatory agencies,
                        infrastructure providers, and media partners.</p>
                </div>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <a href="{{ route('expo') }}" class="btn-primary btn-sm"
                        style="background:var(--tp-navy); border-color:var(--tp-navy);">All Sponsors</a>
                    <a href="{{ route('contact', ['type' => 'sponsorship']) }}" class="btn-primary btn-sm"
                        style="background:var(--tp-orange); border-color:var(--tp-orange);">Become a Sponsor</a>
                </div>
            </div>

            <div class="marquee-wrap">
                <div class="marquee-track">
                    @foreach($sponsors as $sponsor)
                        <div class="marquee-item" title="{{ $sponsor->name }}">
                            <img src="{{ asset($sponsor->logo_path) }}" alt="{{ $sponsor->name }}">
                        </div>
                    @endforeach
                    @foreach($sponsors as $sponsor)
                        <div class="marquee-item" title="{{ $sponsor->name }}" aria-hidden="true">
                            <img src="{{ asset($sponsor->logo_path) }}" alt="{{ $sponsor->name }}">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 5. SPEAKERS SECTION -->
    <section class="tp-section-light reveal-section" id="speakers">
        <div class="container">
            <div
                style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:16px; margin-bottom:22px;">
                <div>
                    <h2 class="tp-heading" style="margin-bottom:8px;">KEYNOTE SPEAKERS</h2>
                    <p class="tp-sub" style="margin-bottom:0;">Hear from Ministers, NCC, NITDA, NIMC leadership, and C-suite
                        technology pioneers.</p>
                </div>
                <a href="{{ route('speakers') }}" class="btn-primary btn-sm"
                    style="background:var(--tp-navy); border-color:var(--tp-navy);">View All
                    {{ $featuredSpeakers->count() }} Speakers</a>
            </div>

            <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:28px;" id="homeSpeakerTabs">
                @foreach(['all' => 'All Speakers', 'keynote' => 'Keynote', 'speaker' => 'Speaker', 'panelist' => 'Panelist', 'guest' => 'Special Guest'] as $catKey => $catLabel)
                    <button type="button" class="country-card {{ $catKey === 'all' ? 'active' : '' }}"
                        style="padding:8px 18px; border-radius:999px; font-size:13px; font-weight:700; width:auto;"
                        data-speaker-cat="{{ $catKey }}" onclick="filterHomeSpeakers('{{ $catKey }}', this)">
                        {{ $catLabel }}
                    </button>
                @endforeach
            </div>

            <div class="grid-3" id="homeSpeakersGrid">
                @foreach($featuredSpeakers as $speaker)
                    <div class="tp-speaker-card" data-category="{{ $speaker->category }}">
                        <div class="speaker-img-wrap">
                            <img src="{{ asset($speaker->image_path) }}" alt="{{ $speaker->name }}" loading="lazy" decoding="async">
                            <span class="speaker-badge"
                                style="background:#0A2558; color:#FFFFFF; border-color:#FACC15;">{{ $speaker->category === 'guest' ? 'Special Guest' : ucfirst($speaker->category) }}</span>
                        </div>
                        <div style="padding:20px;">
                            <h3 style="margin:0 0 4px; font-size:18px; color:var(--tp-navy);">{{ $speaker->name }}</h3>
                            <div style="color:var(--tp-orange); font-size:13px; font-weight:700; margin-bottom:4px;">
                                {{ $speaker->title }}</div>
                            <div style="color:var(--tp-blue); font-size:12px; font-weight:600; margin-bottom:10px;">
                                {{ $speaker->organization }}</div>
                            <p style="color:var(--tp-slate); font-size:13px; margin:0;">{{ $speaker->bio }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FINAL CONVERSION CTA -->
    <section class="tp-section-navy reveal-section" style="text-align:center; border-top:4px solid var(--tp-orange);">
        <div class="container" style="max-width:780px;">
            <span class="tp-hero-kicker">Be Part of the Quantum Shift</span>
            <h2 class="tp-heading" style="margin-bottom:14px;">Join Africa's Digital Leaders at Oriental Hotel, Lagos</h2>
            <p class="tp-sub" style="margin:0 auto 28px;">
                Register for TOTEXPO 2027, reserve an exhibition pavilion, or partner with the Titans of Tech Africa Awards.
            </p>
            <div style="display:flex; justify-content:center; gap:14px; flex-wrap:wrap;">
                <a href="{{ route('register') }}" class="btn-primary"
                    style="background:var(--tp-orange); border-color:var(--tp-orange);">Register as Delegate</a>
                <a href="{{ route('contact', ['type' => 'sponsorship']) }}" class="btn-outline"
                    style="border-color:#fff;">Request Sponsorship Deck</a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function selectCountry(id, name, city, focus) {
            document.querySelectorAll('.country-card').forEach(el => el.classList.remove('active'));
            const card = document.querySelector('.country-card[data-country="' + id + '"]');
            if (card) card.classList.add('active');

            document.querySelectorAll('.map-pin circle.pin-dot').forEach(el => {
                el.setAttribute('fill', '#FACC15');
                el.setAttribute('r', '6');
            });
            const activePin = document.querySelector('#pin-' + id + ' circle.pin-dot');
            if (activePin) {
                activePin.setAttribute('fill', '#F97316');
                activePin.setAttribute('r', '8');
            }

            document.getElementById('mapCountryTitle').innerHTML = name + ' &mdash; ' + city;
            document.getElementById('mapCountryDesc').textContent = focus;
        }

        (function () {
            const counters = document.querySelectorAll('.count-up');
            if (!counters.length) return;

            function animateCounter(el) {
                const target = parseInt(el.dataset.target || '0', 10);
                const suffix = el.dataset.suffix || '';
                const duration = 1600;
                const start = performance.now();

                function step(now) {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const current = Math.round(target * eased);
                    el.textContent = current.toLocaleString() + suffix;
                    if (progress < 1) {
                        requestAnimationFrame(step);
                    } else {
                        el.textContent = target.toLocaleString() + suffix;
                    }
                }
                requestAnimationFrame(step);
            }

            let started = false;
            function startAll() {
                if (started) return;
                started = true;
                counters.forEach(animateCounter);
            }

            const statsSection = document.getElementById('about-stats');
            if (statsSection) {
                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver((entries, obs) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                startAll();
                                obs.disconnect();
                            }
                        });
                    }, { threshold: 0.1 });
                    observer.observe(statsSection);
                } else {
                    startAll();
                }
            }
        })();

        (function () {
            const sections = document.querySelectorAll('.reveal-section');
            if (!sections.length) return;

            const isMobile = window.innerWidth <= 768;
            if (isMobile) {
                sections.forEach(s => s.classList.add('is-visible'));
                return;
            }

            sections.forEach(sec => {
                const items = sec.querySelectorAll('.industry-card, .country-card, .event-card, .tp-speaker-card, .stat-box, .card');
                items.forEach((item, idx) => {
                    item.classList.add('reveal-item');
                    item.style.transitionDelay = Math.min(idx * 50, 250) + 'ms';
                });
            });

            if (!('IntersectionObserver' in window)) {
                sections.forEach(s => s.classList.add('is-visible'));
                return;
            }

            const revObs = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.01, rootMargin: '0px 0px 80px 0px' });

            sections.forEach(s => revObs.observe(s));
        })();

        function filterHomeSpeakers(category, btn) {
            document.querySelectorAll('#homeSpeakerTabs button').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');

            document.querySelectorAll('#homeSpeakersGrid .tp-speaker-card').forEach(card => {
                const match = category === 'all' || card.dataset.category === category;
                card.style.display = match ? '' : 'none';
            });
        }
    </script>
@endpush