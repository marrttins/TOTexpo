@extends('layouts.app')

@section('title', 'Event Gallery | TOTEXPO')

@push('styles')
<style>
    .gallery-item {
        cursor: pointer;
        display: flex;
        flex-direction: column;
    }
    .gallery-thumb {
        aspect-ratio: 4 / 3;
        overflow: hidden;
    }
    .gallery-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .gallery-item:hover .gallery-thumb img {
        transform: scale(1.06);
    }
    .lightbox {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(7, 25, 61, 0.92);
        z-index: 100;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }
    .lightbox.open {
        display: flex;
    }
    .lightbox img {
        max-width: 92vw;
        max-height: 85vh;
        border-radius: 12px;
        border: 2px solid #FACC15;
    }
</style>
@endpush

@section('content')
    <section class="page-banner">
        <div class="container">
            <span class="eyebrow">Visual Archive</span>
            <h1 class="section-title">TOTEXPO Event Gallery</h1>
            <p class="section-desc" style="max-width:720px;">
                Memorable moments from keynote stages, interactive tech exhibitions, and the Titans of Tech Africa Awards.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:32px;">
                <a href="{{ route('gallery') }}" class="{{ $selectedCategory === 'all' ? 'btn-primary btn-sm' : 'btn-outline btn-sm' }}">
                    All Photos
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('gallery', ['category' => $cat->slug]) }}"
                       class="{{ $selectedCategory === $cat->slug ? 'btn-primary btn-sm' : 'btn-outline btn-sm' }}">
                        {{ $cat->title }}
                    </a>
                @endforeach
            </div>

            <div class="grid-3">
                @forelse($photos as $photo)
                    <div class="card gallery-item" onclick="openLightbox('{{ asset($photo->image_path) }}')">
                        <div class="gallery-thumb">
                            <img src="{{ asset($photo->image_path) }}" alt="{{ $photo->title }}" loading="lazy">
                        </div>
                        <div style="padding:14px 16px;">
                            <span style="display:inline-block; background:#fff7ed; border:1px solid var(--tot-orange); color:var(--tot-orange); padding:2px 10px; border-radius:999px; font-size:11px; font-weight:700; margin-bottom:6px;">
                                {{ $photo->galleryCategory?->title ?? $photo->category }}
                            </span>
                            <div style="font-size:14px; font-weight:700; color:var(--tot-blue);">{{ $photo->title }}</div>
                        </div>
                    </div>
                @empty
                    <p style="color:var(--tot-muted);">No photos found in this category yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    @if(isset($videos) && $videos->count())
        <section class="section section-alt" id="videos">
            <div class="container">
                <div class="section-header">
                    <span class="eyebrow">Video Archive</span>
                    <h2 class="section-title">Previous Program &amp; Event Videos</h2>
                    <p class="section-desc">Watch keynote highlights, panel discussions, and Titans of Tech Africa Awards moments.</p>
                </div>

                <div class="grid-2" style="gap:24px;">
                    @foreach($videos as $video)
                        <div class="card" style="padding:16px;">
                            <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:10px; background:#07193D; margin-bottom:14px;">
                                <iframe
                                    src="https://www.youtube.com/embed/{{ $video->youtube_id }}"
                                    title="{{ $video->title }}"
                                    style="position:absolute; top:0; left:0; width:100%; height:100%; border:0;"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen
                                    loading="lazy"></iframe>
                            </div>
                            <span style="display:inline-block; background:#fff7ed; border:1px solid var(--tp-orange); color:var(--tp-orange); padding:3px 10px; border-radius:999px; font-size:11px; font-weight:700; margin-bottom:6px;">
                                {{ $video->category }}
                            </span>
                            <h3 style="margin:0; font-size:17px; color:var(--tot-blue);">{{ $video->title }}</h3>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <div class="lightbox" id="galleryLightbox" onclick="this.classList.remove('open')">
        <img id="lightboxImg" src="" alt="Gallery Preview">
    </div>
@endsection

@push('scripts')
<script>
    function openLightbox(src) {
        document.getElementById('lightboxImg').src = src;
        document.getElementById('galleryLightbox').classList.add('open');
    }
</script>
@endpush
