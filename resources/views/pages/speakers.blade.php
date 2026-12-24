@extends('layouts.app')

@section('title', 'Speakers & Panelists | TOTEXPO 2026')

@section('content')
    <section class="page-banner">
        <div class="container">
            <span class="eyebrow">2026 Faculty</span>
            <h1 class="section-title">Keynote <span>Speakers &amp; Panelists</span></h1>
            <p class="section-desc" style="max-width:720px;">
                Meet the ministers, regulatory leaders, and technology executives shaping Nigeria's digital future at TOTEXPO 2026.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:36px;">
                @foreach(['all' => 'All Speakers', 'keynote' => 'Keynotes', 'speaker' => 'Speakers', 'panelist' => 'Panelists', 'guest' => 'Special Guests'] as $key => $label)
                    <a href="{{ route('speakers', $key === 'all' ? [] : ['category' => $key]) }}"
                       class="{{ $category === $key ? 'btn-primary btn-sm' : 'btn-outline btn-sm' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="grid-3">
                @foreach($speakers as $speaker)
                    <div class="card">
                        <div class="speaker-img-wrap">
                            <img src="{{ asset($speaker->image_path) }}" alt="{{ $speaker->name }}">
                            <span class="speaker-badge">{{ $speaker->category === 'guest' ? 'Special Guest' : ucfirst($speaker->category) }}</span>
                        </div>
                        <div style="padding:22px;">
                            <h3 style="margin:0 0 4px; font-size:19px;">{{ $speaker->name }}</h3>
                            <div style="color:var(--tot-orange); font-size:13px; font-weight:600; margin-bottom:6px;">{{ $speaker->title }}</div>
                            <div style="color:var(--tot-gold); font-size:12px; margin-bottom:12px;">{{ $speaker->organization }}</div>
                            <p style="color:var(--tot-muted); font-size:14px; margin:0;">{{ $speaker->bio }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
