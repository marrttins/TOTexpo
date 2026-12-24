@extends('layouts.app')

@section('title', 'Gate Pass — ' . $registration->reference_code . ' | TOTEXPO 2027')

@section('content')
    <section class="page-banner">
        <div class="container">
            <span class="eyebrow">Entrance Gate Pass</span>
            <h1 class="section-title">TOTCE 2027 Delegate Pass</h1>
            <p class="section-desc">Present this barcode at the Oriental Hotel entrance for instant accreditation.</p>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container" style="max-width:620px;">
            <div class="card" style="padding:32px; text-align:center;">
                <div style="display:inline-block; padding:6px 14px; border-radius:999px; background:#ecfdf5; border:1px solid #34d399; color:#065f46; font-size:12px; font-weight:800; text-transform:uppercase; margin-bottom:16px;">
                    Status: {{ strtoupper($registration->status) }}
                </div>

                <h2 style="margin:0 0 4px; color:var(--tot-blue); font-size:26px;">{{ $registration->full_name }}</h2>
                <div style="color:var(--tot-orange); font-weight:700; font-size:15px; margin-bottom:4px;">{{ $registration->organization }}</div>
                @if($registration->job_title)
                    <div style="color:var(--tot-muted); font-size:14px; margin-bottom:18px;">{{ $registration->job_title }}</div>
                @endif

                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px; margin:18px 0;">
                    <div style="font-size:12px; font-weight:700; color:var(--tot-muted); text-transform:uppercase; margin-bottom:10px;">
                        {{ strtoupper(str_replace('_', ' ', $registration->ticket_type)) }} PASS
                    </div>
                    <div style="display:flex; justify-content:center;">
                        {!! \App\Services\BarcodeGenerator::svg($registration->reference_code, 72) !!}
                    </div>
                </div>

                <div style="font-size:13px; color:var(--tot-muted); margin-bottom:22px;">
                    <strong>Date:</strong> {{ $site['event_date'] ?? 'July 23, 2027' }} &bull;
                    <strong>Venue:</strong> {{ $site['event_venue'] ?? 'Oriental Hotel, Lekki, Lagos' }}
                </div>

                <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
                    <button type="button" onclick="window.print()" class="btn-primary btn-sm">Print Gate Pass</button>
                    <a href="{{ route('home') }}" class="btn-outline btn-sm">Back to Home</a>
                </div>
            </div>
        </div>
    </section>
@endsection
