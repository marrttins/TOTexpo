<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $site['meta_title'] ?? 'Titans of Tech Conference & Expo 2026 | Quantum Shift')</title>
    <meta name="description" content="{{ $site['meta_description'] ?? '' }}">
    <meta name="keywords" content="{{ $site['meta_keywords'] ?? '' }}">
    @if(!empty($site['favicon_path']))
        <link rel="icon" href="{{ asset($site['favicon_path']) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@600;700;800&family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/totexpo.css') }}?v={{ filemtime(public_path('css/totexpo.css')) }}">
    @stack('styles')
</head>
<body>
    <div class="top-bar">
        <div class="container top-bar-inner">
            <div>
                <strong>TOTEXPO 2027</strong> &bull; Theme: <em>{{ $site['tagline'] ?? 'DIGITAL SOVEREIGNTY' }}</em>
            </div>
            <div>
                {{ $site['event_edition'] ?? 'LIVE Lagos - Nigeria' }} &bull; {{ $site['event_date'] ?? 'July 23, 2027' }} &bull; {{ $site['event_time'] ?? '9:00pm' }} &bull; {{ $site['event_venue'] ?? 'Oriental Hotel, Lekki, Lagos' }} &bull; <a href="mailto:{{ $site['support_email'] ?? 'Info@totexpo.com.ng' }}" style="text-decoration:underline;">{{ $site['support_email'] ?? 'Info@totexpo.com.ng' }}</a>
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
                        {{ $site['footer_about'] ?? "Nigeria's premier gathering for digital economy policymakers, telecom operators, AI innovators, cybersecurity leaders, and enterprise builders. Convened by Don Pedro Aganbi & TechTV Global Network." }}
                    </p>
                    <div style="display:inline-block; background:rgba(255,255,255,0.08); border:1px solid rgba(250,204,21,0.35); border-radius:8px; padding:8px 14px; font-size:12px; font-weight:700; color:#FACC15;">
                        Theme: {{ $site['tagline'] ?? 'DIGITAL SOVEREIGNTY' }}
                    </div>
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
                        <li style="margin-top:8px; display:flex; align-items:center; gap:12px;">
                            <a href="{{ route('register') }}" class="btn-primary btn-sm">Reserve Seat</a>
                            <a href="{{ route('admin.login') }}" style="font-size:12px; color:#cbd5e1;">Admin</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; 2027 Titans of Tech Conference &amp; Expo (TOTEXPO). All rights reserved.</span>
                <span>TOTCE 2027 | {{ $site['tagline'] ?? 'DIGITAL SOVEREIGNTY' }}</span>
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
