@extends('layouts.app')

@section('title', 'Titans of Tech Africa Awards 2027 | TOTEXPO')

@section('content')
    <section class="page-banner" @if(!empty($site['awards_banner_path'])) style="background: linear-gradient(135deg, rgba(7,25,61,0.88) 0%, rgba(29,78,216,0.80) 60%, rgba(10,37,88,0.92) 100%), url('{{ asset($site['awards_banner_path']) }}') center/cover no-repeat;" @endif>
        <div class="container">
            <span class="eyebrow">23rd Edition &bull; The Tech Industry Grammys</span>
            <h1 class="section-title">Titans of Tech Africa Awards (TOTA)</h1>
            <p class="section-desc" style="max-width:740px;">
                23 Years of Celebrating Technology Excellence — honoring trailblazing pioneers, innovators, icons, and institutions shaping Africa's digital future.
            </p>
            <div style="display:flex; flex-wrap:wrap; gap:14px; margin-top:22px; font-size:14px; color:#FACC15; font-weight:700;">
                <span>Date: {{ $site['event_date'] ?? 'July 23, 2027' }}</span>
                <span>&bull;</span>
                <span>Evening Gala: 6:00 PM &ndash; 8:00 PM</span>
                <span>&bull;</span>
                <span>Venue: Grand Ballroom, {{ $site['event_venue'] ?? 'Oriental Hotel, Lekki, Lagos' }}</span>
                <span>&bull;</span>
                <span>Official Website: <a href="https://www.titansoftechawards.com" target="_blank" rel="noopener noreferrer" style="color:#ffffff; text-decoration:underline;">www.titansoftechawards.com</a></span>
            </div>
        </div>
    </section>

    <!-- UPCOMING 2027 EVENT INFORMATION -->
    <section class="section">
        <div class="container grid-2" style="align-items:center; gap:36px; margin-bottom:56px;">
            @if(!empty($site['award_trophy_path']))
            <div>
                <img src="{{ asset($site['award_trophy_path']) }}" alt="Titans of Tech Award Trophy" style="width:100%; border-radius:16px; border:1px solid var(--tot-border);">
            </div>
            @endif
            <div>
                <span class="eyebrow">Upcoming Event &bull; {{ $site['event_date'] ?? 'July 23, 2027' }}</span>
                <h2 class="section-title">23rd Edition Awards &amp; Gala</h2>
                <p style="color:var(--tot-muted); margin-bottom:14px; line-height:1.7;">
                    Popularly regarded as Nigeria's <strong>Tech Industry Grammy</strong>, the <strong>Titans of Tech Africa Awards (TOTA)</strong> returns on <strong>{{ $site['event_date'] ?? 'July 23, 2027' }}</strong> (Evening Session: <strong>6:00 PM &ndash; 8:00 PM</strong>) at the <strong>Grand Ballroom, {{ $site['event_venue'] ?? 'Oriental Hotel, Lekki, Lagos' }}</strong> under the theme <strong>{{ $site['tagline'] ?? 'DIGITAL SOVEREIGNTY' }}</strong>.
                </p>
                <div class="card" style="padding:20px; margin-bottom:20px;">
                    <div style="font-size:12px; color:var(--tot-orange); font-weight:800; text-transform:uppercase; margin-bottom:8px;">Upcoming Evening Programme</div>
                    <ul style="list-style:none; padding:0; margin:0; display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:8px; font-size:14px; color:var(--tot-text);">
                        <li>&bull; Red carpet &amp; networking</li>
                        <li>&bull; Awards presentation</li>
                        <li>&bull; Corporate recognition</li>
                        <li>&bull; Special industry honours</li>
                        <li>&bull; Dinner &amp; entertainment</li>
                        <li>&bull; Executive celebration</li>
                    </ul>
                </div>
                <div class="card" style="padding:18px; margin-bottom:22px;">
                    <div style="font-size:11px; color:var(--tot-orange); font-weight:800; text-transform:uppercase;">Lifetime Achievement Spotlight</div>
                    <div style="font-size:17px; font-weight:700; color:var(--tot-blue); margin:4px 0;">Prof. Adenike Osofisan</div>
                    <div style="font-size:13px; color:var(--tot-muted);">Celebrated as Africa's First Lady of Computer Science for decades of academic and ecosystem leadership.</div>
                </div>
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <a href="{{ route('register', ['tier' => 'awards_gala']) }}" class="btn-primary">Reserve Gala Seat</a>
                    <a href="{{ route('contact', ['type' => 'awards']) }}" class="btn-outline">Submit a Nomination</a>
                    <a href="{{ route('events.show', 'tot-africa-awards') }}" class="btn-outline">Full TOTA Details</a>
                    <a href="https://www.titansoftechawards.com" target="_blank" rel="noopener noreferrer" class="btn-outline">Visit www.titansoftechawards.com</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="section-header center">
                <span class="eyebrow">2027 Categories</span>
                <h2 class="section-title">Award Categories</h2>
            </div>

            <div class="grid-3">
                @foreach($categories as $category)
                    <div class="card" style="padding:26px;">
                        <span style="display:inline-block; background:#fff7ed; border:1px solid var(--tot-orange); color:var(--tot-orange); padding:4px 12px; border-radius:999px; font-size:11px; font-weight:700; margin-bottom:12px;">
                            {{ $category->sector }}
                        </span>
                        <h3 style="margin:0 0 10px; font-size:19px; color:var(--tot-blue);">{{ $category->name }}</h3>
                        <p style="color:var(--tot-muted); font-size:14px; margin:0 0 14px;">{{ $category->description }}</p>
                        @if($category->past_winner)
                            <div style="font-size:12px; color:var(--tot-orange); font-weight:600;">
                                Honoree / Status: <span style="color:var(--tot-blue);">{{ $category->past_winner }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
