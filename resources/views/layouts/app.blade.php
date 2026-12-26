<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $site['meta_title'] ?? 'Titans of Tech Conference & Expo 2027 | Digital Sovereignty')</title>
    <meta name="description" content="@yield('meta_description', $site['meta_description'] ?? '')">
    <meta name="keywords" content="{{ $site['meta_keywords'] ?? '' }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Social & AI Preview -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="Titans of Tech Conference & Expo (TOTEXPO)">
    <meta property="og:title" content="@yield('title', $site['meta_title'] ?? 'Titans of Tech Conference & Expo 2027 | Digital Sovereignty')">
    <meta property="og:description" content="@yield('meta_description', $site['meta_description'] ?? '')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="en_NG">
    <?php $ogImg = trim($__env->yieldContent('og_image')) ?: ($site['hero_banner_path'] ?? ($site['logo_path'] ?? 'images/logos/totce-logo.png')); ?>
    @if(!empty($ogImg))
        <meta property="og:image" content="{{ asset($ogImg) }}">
        <meta name="twitter:image" content="{{ asset($ogImg) }}">
    @endif

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $site['meta_title'] ?? 'Titans of Tech Conference & Expo 2027 | Digital Sovereignty')">
    <meta name="twitter:description" content="@yield('meta_description', $site['meta_description'] ?? '')">

    @if(!empty($site['favicon_path']))
        <link rel="icon" href="{{ asset($site['favicon_path']) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@600;700;800&family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/totexpo.css') }}?v={{ filemtime(public_path('css/totexpo.css')) }}">
    @stack('styles')
    <script type="application/ld+json">
        {!! json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'Titans of Tech Conference & Expo (TOTEXPO)',
            'url' => url('/'),
            'logo' => !empty($site['logo_path']) ? asset($site['logo_path']) : asset('images/logos/totce-logo.png'),
            'email' => $site['support_email'] ?? 'Info@totexpo.com.ng',
            'founder' => [
                '@type' => 'Person',
                'name' => $site['convener_name'] ?? 'Don Pedro Aganbi',
                'jobTitle' => 'Project Coordinator',
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $site['support_address'] ?? 'Oriental Hotel, Lekki, Lagos',
                'addressLocality' => 'Lagos',
                'addressCountry' => 'NG',
            ],
            'sameAs' => array_values(array_filter([
                $site['social_facebook'] ?? null,
                $site['social_x'] ?? null,
                $site['social_linkedin'] ?? null,
                $site['social_instagram'] ?? null,
                $site['social_youtube'] ?? null,
                $site['social_tiktok'] ?? null,
            ])) ?: null,
        ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @stack('structured_data')

    @if(!empty($site['google_site_verification']))
        @if(str_starts_with(trim($site['google_site_verification']), '<'))
            {!! trim($site['google_site_verification']) !!}
        @else
            <meta name="google-site-verification" content="{{ trim($site['google_site_verification']) }}">
        @endif
    @endif

    @if(!empty($site['google_adsense_id']))
        @if(str_starts_with(trim($site['google_adsense_id']), '<'))
            {!! trim($site['google_adsense_id']) !!}
        @else
            <meta name="google-adsense-account" content="{{ trim($site['google_adsense_id']) }}">
            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ trim($site['google_adsense_id']) }}" crossorigin="anonymous"></script>
        @endif
    @endif

    @if(!empty($site['google_analytics_id']))
        @if(str_starts_with(trim($site['google_analytics_id']), '<'))
            {!! trim($site['google_analytics_id']) !!}
        @elseif(str_starts_with(strtoupper(trim($site['google_analytics_id'])), 'GTM-'))
            <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ trim($site['google_analytics_id']) }}');</script>
        @else
            <script async src="https://www.googletagmanager.com/gtag/js?id={{ trim($site['google_analytics_id']) }}"></script>
            <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ trim($site['google_analytics_id']) }}');</script>
        @endif
    @endif

    @if(!empty($site['header_scripts']))
        {!! $site['header_scripts'] !!}
    @endif
</head>
<body>
    @if(!empty($site['body_scripts']))
        {!! $site['body_scripts'] !!}
    @endif
    <div class="top-bar">
        <div class="container top-bar-inner">
            <div>
                <strong>TOTEXPO 2027</strong> &bull; Theme: <em>{{ $site['tagline'] ?? 'DIGITAL SOVEREIGNTY' }}</em>
            </div>
            <div>
                {{ $site['event_edition'] ?? 'LIVE Lagos - Nigeria' }} &bull; {{ $site['event_date'] ?? 'July 23, 2027' }} &bull; {{ $site['event_time'] ?? '9:00 AM' }} &bull; {{ $site['event_venue'] ?? 'Oriental Hotel, Lekki, Lagos' }} &bull; <a href="mailto:{{ $site['support_email'] ?? 'Info@totexpo.com.ng' }}" style="text-decoration:underline;">{{ $site['support_email'] ?? 'Info@totexpo.com.ng' }}</a>
            </div>
        </div>
    </div>

    <header class="site-header">
        <div class="container nav-wrap">
            <a href="{{ route('home') }}" class="brand">
                @if(!empty($site['logo_path']))
                    <img src="{{ asset($site['logo_path']) }}" alt="TOTEXPO Logo">
                @else
                    <div class="brand-text">
                        <span class="brand-title">{{ $site['site_title'] ?? 'TITANS OF TECH' }}</span>
                        <span class="brand-sub">{{ $site['site_subtitle'] ?? 'Conference & Expo' }}</span>
                    </div>
                @endif
            </a>

            <nav class="nav-links" id="mainNav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                <a href="{{ route('speakers') }}" class="{{ request()->routeIs('speakers') ? 'active' : '' }}">Speakers</a>
                <a href="{{ route('agenda') }}" class="{{ request()->routeIs('agenda') ? 'active' : '' }}">Agenda</a>
                <a href="{{ route('expo') }}" class="{{ request()->routeIs('expo') ? 'active' : '' }}">Expo &amp; Sponsors</a>
                <a href="{{ route('awards') }}" class="{{ request()->routeIs('awards') ? 'active' : '' }}">TOT Awards</a>
                <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active' : '' }}">Gallery</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                <a href="{{ route('register') }}" class="btn-primary btn-sm">Register Now</a>
            </nav>

            <button class="mobile-toggle" onclick="document.getElementById('mainNav').classList.toggle('open')" aria-label="Toggle Menu">
                &#9776;
            </button>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="brand" style="margin-bottom: 16px;">
                        @if(!empty($site['logo_path']))
                            <img src="{{ asset($site['logo_path']) }}" alt="TOTEXPO Logo" style="height:52px; background:#fff; padding:4px; border-radius:8px;">
                        @else
                            <div class="brand-text">
                                <span class="brand-title" style="color:#ffffff;">{{ $site['site_title'] ?? 'TITANS OF TECH' }}</span>
                                <span class="brand-sub" style="color:#FACC15;">{{ $site['site_subtitle'] ?? 'Conference & Expo 2027' }}</span>
                            </div>
                        @endif
                    </div>
                    <p style="color:#dbeafe; font-size: 14px; line-height:1.65; margin:0 0 14px;">
                        {{ $site['footer_about'] ?? "Nigeria's premier gathering for digital economy policymakers, telecom operators, AI innovators, cybersecurity leaders, and enterprise builders. Project Coordinator: Don Pedro Aganbi." }}
                    </p>
                    <div style="display:inline-block; background:rgba(255,255,255,0.08); border:1px solid rgba(250,204,21,0.35); border-radius:8px; padding:8px 14px; font-size:12px; font-weight:700; color:#FACC15;">
                        Theme: {{ $site['tagline'] ?? 'DIGITAL SOVEREIGNTY' }}
                    </div>

                    <?php
                        $socialLinks = array_filter([
                            'facebook' => ['url' => $site['social_facebook'] ?? '', 'label' => 'Facebook'],
                            'x' => ['url' => $site['social_x'] ?? '', 'label' => 'X (Twitter)'],
                            'linkedin' => ['url' => $site['social_linkedin'] ?? '', 'label' => 'LinkedIn'],
                            'instagram' => ['url' => $site['social_instagram'] ?? '', 'label' => 'Instagram'],
                            'youtube' => ['url' => $site['social_youtube'] ?? '', 'label' => 'YouTube'],
                            'tiktok' => ['url' => $site['social_tiktok'] ?? '', 'label' => 'TikTok'],
                            'whatsapp' => ['url' => $site['social_whatsapp'] ?? '', 'label' => 'WhatsApp'],
                        ], fn ($item) => !empty(trim($item['url'])));
                    ?>
                    @if(!empty($socialLinks))
                        <div style="display:flex; flex-wrap:wrap; gap:10px; margin-top:16px;" aria-label="Social Media Links">
                            @foreach($socialLinks as $network => $social)
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}" style="width:36px; height:36px; border-radius:999px; background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2); color:#ffffff; display:inline-flex; align-items:center; justify-content:center; transition:background 0.15s ease;">
                                    @if($network === 'facebook')
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.7V4.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.5-4 4.2V11H8v3h2.4v8h3.1z"/></svg>
                                    @elseif($network === 'x')
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2H21.5l-7.11 8.13L22.75 22h-6.54l-5.12-6.7L5.23 22H1.97l7.6-8.69L1.5 2h6.7l4.63 6.12L18.244 2zm-1.14 18h1.8L7.23 3.9H5.3L17.104 20z"/></svg>
                                    @elseif($network === 'linkedin')
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.94 8.5H3.56V19.5H6.94V8.5ZM5.25 3.5C4.14 3.5 3.25 4.39 3.25 5.5C3.25 6.6 4.14 7.5 5.25 7.5C6.35 7.5 7.25 6.6 7.25 5.5C7.25 4.39 6.35 3.5 5.25 3.5ZM20.44 13.02C20.44 9.88 18.76 8.22 16.16 8.22C14.37 8.22 13.48 9.2 13.02 9.93V8.5H9.65C9.7 9.48 9.65 19.5 9.65 19.5H13.02V13.36C13.02 13.02 13.05 12.69 13.15 12.45C13.42 11.78 14.03 11.09 15.07 11.09C16.41 11.09 17.06 12.11 17.06 13.6V19.5H20.44V13.02Z"/></svg>
                                    @elseif($network === 'instagram')
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 2A3.75 3.75 0 0 0 4 7.75v8.5A3.75 3.75 0 0 0 7.75 20h8.5A3.75 3.75 0 0 0 20 16.25v-8.5A3.75 3.75 0 0 0 16.25 4h-8.5zm9.5 1.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/></svg>
                                    @elseif($network === 'youtube')
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.95C17.93 4.78 12 4.78 12 4.78s-5.93 0-7.64.46A2.75 2.75 0 0 0 2.42 7.19 28.6 28.6 0 0 0 2 12a28.6 28.6 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.95c1.71.46 7.64.46 7.64.46s5.93 0 7.64-.46a2.75 2.75 0 0 0 1.94-1.95A28.6 28.6 0 0 0 22 12a28.6 28.6 0 0 0-.42-4.81zM10 15.1V8.9l5.33 3.1L10 15.1z"/></svg>
                                    @elseif($network === 'tiktok')
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.6 5.82s.51.5 0 0A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 0 1-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3s-1.88.09-3.24-1.48z"/></svg>
                                    @elseif($network === 'whatsapp')
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.94 9.94 0 0 0-8.48 15.16L2 22l4.97-1.52A9.95 9.95 0 1 0 12.04 2zm5.79 14.12c-.24.68-1.4 1.3-1.93 1.38-.5.08-1.13.11-1.83-.11-.42-.14-.96-.31-1.66-.61-2.92-1.26-4.82-4.21-4.96-4.4-.15-.19-1.18-1.57-1.18-3s.75-2.13 1.02-2.42c.27-.29.59-.36.79-.36h.57c.18 0 .43-.07.67.51.24.59.84 2.04.91 2.19.07.15.12.32.02.51-.1.19-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.61.17.29.77 1.27 1.65 2.05 1.14 1.01 2.1 1.33 2.39 1.48.29.15.46.12.63-.07.17-.2.73-.85.93-1.14.2-.29.39-.24.66-.14.27.1 1.72.81 2.01.96.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/></svg>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div>
                    <h4 class="footer-heading">Conference</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('about') }}">About TOTEXPO</a></li>
                        <li><a href="{{ route('speakers') }}">Keynote Speakers</a></li>
                        <li><a href="{{ route('agenda') }}">2027 Agenda &amp; Structure</a></li>
                        <li><a href="{{ route('gallery') }}">Event Gallery</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-heading">Participate</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('register') }}">Register as Delegate</a></li>
                        <li><a href="{{ asset('docs/TOTEXPO-Prospectus.pdf') }}" target="_blank" rel="noopener">Download Prospectus</a></li>
                        <li><a href="{{ route('expo') }}">Expo &amp; Sponsors</a></li>
                        <li><a href="{{ route('awards') }}">TOT Africa Awards (23rd Ed.)</a></li>
                        <li><a href="{{ route('contact', ['type' => 'speaking']) }}">Apply to Speak</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-heading">2027 Event &amp; Contact</h4>
                    <ul class="footer-links">
                        <li><strong>Date:</strong> {{ $site['event_date'] ?? 'July 23, 2027' }}</li>
                        <li><strong>Morning Session:</strong> 9:00 AM &ndash; 4:00 PM</li>
                        <li><strong>Awards Gala:</strong> 6:00 PM &ndash; 8:00 PM</li>
                        <li><strong>Venue:</strong> {{ $site['event_venue'] ?? 'Oriental Hotel, Lekki, Lagos' }}</li>
                        <li><strong>Email:</strong> <a href="mailto:{{ $site['support_email'] ?? 'Info@totexpo.com.ng' }}" style="text-decoration:underline;">{{ $site['support_email'] ?? 'Info@totexpo.com.ng' }}</a></li>
                        <li><strong>Phone:</strong> {{ $site['support_phone'] ?? '+234 800 TOT EXPO' }}</li>
                        <li style="margin-top:8px;">
                            <a href="{{ route('register') }}" class="btn-primary btn-sm">Reserve Seat</a>
                        </li>
                    </ul>
                </div>

                @if(!empty($site['powered_by_logo_path']))
                    <div>
                        <h4 class="footer-heading">Powered By</h4>
                        <div style="background:#ffffff; border-radius:12px; padding:14px 18px; display:inline-flex; align-items:center; justify-content:center; max-width:100%; box-shadow:0 8px 24px rgba(0,0,0,0.2);">
                            <img src="{{ asset($site['powered_by_logo_path']) }}" alt="Powered by" style="max-width:180px; max-height:76px; width:auto; height:auto; object-fit:contain; display:block;">
                        </div>
                    </div>
                @endif
            </div>

            <div class="footer-bottom">
                <span>&copy; 2027 Titans of Tech Conference &amp; Expo (TOTEXPO). All rights reserved.</span>
                <span>TOTCE 2027 | {{ $site['tagline'] ?? 'DIGITAL SOVEREIGNTY' }}</span>
            </div>
        </div>
    </footer>
    @stack('scripts')
    @if(!empty($site['footer_scripts']))
        {!! $site['footer_scripts'] !!}
    @endif
</body>
</html>
