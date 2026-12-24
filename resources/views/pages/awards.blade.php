@extends('layouts.app')

@section('title', 'Titans of Tech Africa Awards 2026 | TOTEXPO')

@section('content')
    <section class="page-banner">
        <div class="container">
            <span class="eyebrow">The Tech Industry Grammys</span>
            <h1 class="section-title">Titans of Tech <span>Africa Awards 2026</span></h1>
            <p class="section-desc" style="max-width:740px;">
                Celebrating trailblazing organizations, telecom pioneers, and visionary leaders driving Africa's digital transformation.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container grid-2" style="align-items:center; margin-bottom:64px;">
            @if(!empty($site['award_trophy_path']))
            <div>
                <img src="{{ asset($site['award_trophy_path']) }}" alt="Titans of Tech Award Trophy" style="width:100%; border-radius:18px; border:2px solid var(--tot-yellow);">
            </div>
            @endif
            <div>
                <span class="eyebrow">Evening Gala &bull; July 17, 2026</span>
                <h2 class="section-title">Honoring Africa's <span>Digital Pioneers</span></h2>
                <p style="color:var(--tot-muted); margin-bottom:16px;">
                    Culminating the Titans of Tech Conference &amp; Expo, the <strong>TOT Africa Awards Gala</strong> recognizes institutions and individuals whose innovation, resilience, and leadership have transformed Nigeria's ICT and telecoms landscape.
                </p>
                <div class="card" style="padding:20px; border-color:rgba(239,215,125,0.4); margin-bottom:24px;">
                    <div style="font-size:12px; color:var(--tot-orange); font-weight:700; text-transform:uppercase;">Lifetime Achievement Spotlight</div>
                    <div style="font-size:18px; font-weight:700; margin:4px 0;">Prof. Adenike Osofisan</div>
                    <div style="font-size:13px; color:var(--tot-muted);">Celebrated as Africa's First Lady of Computer Science for decades of academic and ecosystem leadership.</div>
                </div>
                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <a href="{{ route('register', ['tier' => 'awards_gala']) }}" class="btn-primary">Reserve Gala Seat</a>
                    <a href="{{ route('contact', ['type' => 'awards']) }}" class="btn-outline">Submit a Nomination</a>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="section-header center">
                <span class="eyebrow">2026 Categories</span>
                <h2 class="section-title">Award <span>Categories</span></h2>
            </div>

            <div class="grid-3">
                @foreach($categories as $category)
                    <div class="card" style="padding:26px;">
                        <span style="display:inline-block; background:rgba(247,145,0,0.14); color:var(--tot-gold); padding:4px 12px; border-radius:999px; font-size:11px; font-weight:700; margin-bottom:12px;">
                            {{ $category->sector }}
                        </span>
                        <h3 style="margin:0 0 10px; font-size:19px;">{{ $category->name }}</h3>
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
