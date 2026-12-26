@extends('layouts.app')

@section('title', $event->title . ' | TOTEXPO 2027')
@section('meta_description', $event->summary)
@section('og_image', $event->image_path)

@push('structured_data')
<script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Event',
        'name' => $event->title,
        'description' => $event->summary,
        'startDate' => '2027-07-23T09:00:00+01:00',
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
        'eventStatus' => 'https://schema.org/EventScheduled',
        'image' => [asset($event->image_path)],
        'location' => [
            '@type' => 'Place',
            'name' => $event->venue,
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Lagos',
                'addressCountry' => 'NG',
            ],
        ],
        'organizer' => [
            '@type' => 'Organization',
            'name' => 'Titans of Tech Conference & Expo (TOTEXPO)',
            'url' => url('/'),
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
    <section class="page-banner" style="background: linear-gradient(120deg, rgba(0,39,51,0.92), rgba(31,26,44,0.86)), url('{{ asset($event->image_path) }}') center/cover no-repeat;">
        <div class="container">
            <a href="{{ route('home') }}#our-events" style="display:inline-block; color:var(--tot-gold); font-size:13px; font-weight:600; margin-bottom:14px;">&larr; Back to All Events</a>
            <div>
                <span class="eyebrow" style="border-color:{{ $event->accent_color }};">{{ $event->category }}</span>
            </div>
            <h1 class="section-title">{{ $event->title }}</h1>
            <p class="section-desc" style="max-width:740px;">{{ $event->subtitle }}</p>
            <div style="display:flex; flex-wrap:wrap; gap:14px; margin-top:22px; font-size:14px; color:var(--tot-gold); font-weight:600;">
                <span>Date: {{ $event->date_label }}</span>
                <span>&bull;</span>
                <span>Time: {{ $event->time_label }}</span>
                <span>&bull;</span>
                <span>Venue: {{ $event->venue }}</span>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container grid-2" style="align-items:start;">
            <div>
                <h2 class="section-title" style="font-size:28px;">INTRODUCTION</h2>
                <div style="color:var(--tot-muted); font-size:16px; line-height:1.75; margin-bottom:28px;">
                    {!! nl2br(e($event->description)) !!}
                </div>

                @if($event->highlights)
                    <div class="card" style="padding:26px; margin-bottom:26px;">
                        <h3 style="margin:0 0 14px; color:var(--tot-orange); font-size:18px; text-transform:uppercase;">Why Be a Part?</h3>
                        <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:10px;">
                            @foreach(explode("\n", $event->highlights) as $item)
                                @if(trim($item) !== '')
                                    <li style="color:var(--tot-text); font-size:15px;">
                                        <span style="color:var(--tot-orange); font-weight:800; margin-right:8px;">&#10003;</span>
                                        {{ trim($item) }}
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($event->value_proposition)
                    <div class="card" style="padding:26px; margin-bottom:26px; border-top-color:#FACC15; background:linear-gradient(155deg, #07193D 0%, #1D4ED8 100%); color:#FFFFFF;">
                        <h3 style="margin:0 0 12px; color:#FACC15; font-size:18px; text-transform:uppercase;">Value Proposition</h3>
                        <div style="color:#E6F4F7; font-size:15px; line-height:1.7; margin-bottom:16px;">
                            {!! nl2br(e($event->value_proposition)) !!}
                        </div>
                        <div style="font-family:'Montserrat',sans-serif; font-size:12px; font-weight:800; letter-spacing:0.08em; color:#FACC15;">
                            TOTCE 2027 | DIGITAL SOVEREIGNTY
                        </div>
                    </div>
                @endif

                <div style="display:flex; gap:12px; flex-wrap:wrap;">
                    <a href="{{ route('register') }}" class="btn-primary">Register to Attend</a>
                    <a href="{{ route('contact', ['type' => 'sponsorship']) }}" class="btn-outline">Sponsor This Event</a>
                    @if($event->external_url)
                        <a href="{{ str_starts_with($event->external_url, 'http') ? $event->external_url : 'https://' . $event->external_url }}" target="_blank" rel="noopener" class="btn-outline">
                            Visit {{ preg_replace('#^https?://#', '', $event->external_url) }} &rarr;
                        </a>
                    @endif
                </div>
            </div>

            <div>
                <div class="card" style="padding:20px;">
                    <img src="{{ asset($event->image_path) }}" alt="{{ $event->title }}" style="width:100%; border-radius:12px; margin-bottom:18px;">
                    <div style="font-size:13px; color:var(--tot-muted);">
                        <div style="margin-bottom:8px;"><strong style="color:var(--tot-blue);">Event Track:</strong> {{ $event->category }}</div>
                        <div style="margin-bottom:8px;"><strong style="color:var(--tot-blue);">Schedule:</strong> {{ $event->date_label }} &bull; {{ $event->time_label }}</div>
                        <div style="margin-bottom:8px;"><strong style="color:var(--tot-blue);">Location:</strong> {{ $event->venue }}</div>
                        @if($event->external_url)
                            <div>
                                <strong style="color:var(--tot-blue);">Website:</strong>
                                <a href="{{ str_starts_with($event->external_url, 'http') ? $event->external_url : 'https://' . $event->external_url }}" target="_blank" rel="noopener" style="color:var(--tot-orange); font-weight:600; text-decoration:underline;">
                                    {{ preg_replace('#^https?://#', '', $event->external_url) }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        @if($event->galleryImages->count())
            <div class="container" style="margin-bottom:56px;">
                <span class="eyebrow">Event Photos</span>
                <h2 class="section-title" style="font-size:28px; margin-bottom:24px;">Event <span>Gallery</span></h2>
                <div class="grid-3">
                    @foreach($event->galleryImages as $gImg)
                        <div class="card" style="cursor:pointer; aspect-ratio:4/3;" onclick="document.getElementById('evLightboxImg').src='{{ asset($gImg->image_path) }}'; document.getElementById('evLightbox').style.display='flex';">
                            <img src="{{ asset($gImg->image_path) }}" alt="{{ $gImg->caption ?? $event->title }}" style="width:100%; height:100%; object-fit:cover;">
                        </div>
                    @endforeach
                </div>
            </div>
            <div id="evLightbox" onclick="this.style.display='none'" style="display:none; position:fixed; inset:0; background:rgba(7,25,61,0.92); z-index:100; align-items:center; justify-content:center; padding:24px;">
                <img id="evLightboxImg" src="" alt="Preview" style="max-width:92vw; max-height:85vh; border-radius:12px; border:2px solid #FACC15;">
            </div>
        @endif

        <div class="container">
            <h2 class="section-title" style="font-size:28px; margin-bottom:28px;">More <span>TOTEXPO Events</span></h2>
            <div class="grid-3">
                @foreach($otherEvents as $other)
                    <a href="{{ route('events.show', $other->slug) }}" class="card" style="display:block;">
                        <img src="{{ asset($other->image_path) }}" alt="{{ $other->title }}" style="width:100%; height:180px; object-fit:cover;">
                        <div style="padding:20px;">
                            <span class="eyebrow" style="margin-bottom:8px;">{{ $other->category }}</span>
                            <h3 style="margin:0 0 6px; font-size:18px;">{{ $other->title }}</h3>
                            <p style="margin:0; font-size:13px; color:var(--tot-muted);">{{ $other->summary }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
