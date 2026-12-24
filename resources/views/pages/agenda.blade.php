@extends('layouts.app')

@section('title', 'Conference Agenda | TOTEXPO 2027')

@section('content')
    <section class="page-banner">
        <div class="container">
            <span class="eyebrow">{{ $site['event_date'] ?? 'July 23, 2027' }} &bull; {{ $site['event_venue'] ?? 'Oriental Hotel, Lekki, Lagos' }}</span>
            <h1 class="section-title">Conference <span>Agenda &amp; Schedule</span></h1>
            <p class="section-desc" style="max-width:720px;">
                A full day of executive keynotes, regulatory roundtables, interactive expo showcases, and the 23rd edition of the Titans of Tech Africa Awards Gala.
            </p>
        </div>
    </section>

    @include('partials.event-structure')

    <section class="section">
        <div class="container">
            <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:36px;">
                <a href="{{ route('agenda') }}" class="{{ $track === 'all' ? 'btn-primary btn-sm' : 'btn-outline btn-sm' }}">All Tracks</a>
                @foreach($tracks as $t)
                    <a href="{{ route('agenda', ['track' => $t]) }}" class="{{ $track === $t ? 'btn-primary btn-sm' : 'btn-outline btn-sm' }}">
                        {{ $t }}
                    </a>
                @endforeach
            </div>

            <div style="display:flex; flex-direction:column; gap:20px;">
                @foreach($sessions as $session)
                    <div class="card" style="padding:26px; display:grid; grid-template-columns: 200px 1fr; gap:24px; align-items:start;">
                        <div>
                            <div style="font-family:'Montserrat',sans-serif; font-weight:800; font-size:16px; color:var(--tot-orange);">
                                {{ $session->start_time }} – {{ $session->end_time }}
                            </div>
                            <div style="margin-top:8px; display:inline-block; background:rgba(247,145,0,0.14); color:var(--tot-gold); padding:4px 12px; border-radius:999px; font-size:11px; font-weight:700;">
                                {{ $session->track }}
                            </div>
                            <div style="margin-top:10px; font-size:12px; color:var(--tot-muted);">{{ $session->stage }}</div>
                        </div>
                        <div>
                            <h3 style="margin:0 0 8px; font-size:20px;">{{ $session->title }}</h3>
                            <p style="color:var(--tot-muted); font-size:15px; margin:0 0 12px;">{{ $session->description }}</p>
                            @if($session->speaker_name)
                                <div style="font-size:13px; color:var(--tot-gold);">
                                    <strong>Featuring:</strong> {{ $session->speaker_name }}
                                    @if($session->speaker_role)
                                        <span style="color:var(--tot-muted);"> &mdash; {{ $session->speaker_role }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
