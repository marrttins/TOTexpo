@extends('layouts.app')

@section('title', 'Event Gallery | TOTEXPO')

@push('styles')
<style>
    .gallery-item {
        cursor: pointer;
        aspect-ratio: 4 / 3;
    }
    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .gallery-item:hover img {
        transform: scale(1.06);
    }
    .lightbox {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.92);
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
        border: 1px solid rgba(247, 145, 0, 0.4);
    }
</style>
@endpush

@section('content')
    <section class="page-banner">
        <div class="container">
            <span class="eyebrow">Visual Archive</span>
            <h1 class="section-title">TOTEXPO <span>Event Gallery</span></h1>
            <p class="section-desc" style="max-width:720px;">
                Memorable moments from keynote stages, interactive tech exhibitions, and the Titans of Tech Africa Awards.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container grid-3">
            @foreach($photos as $photo)
                <div class="card gallery-item" onclick="openLightbox('{{ asset($photo->image_path) }}')">
                    <img src="{{ asset($photo->image_path) }}" alt="{{ $photo->title }}" loading="lazy">
                </div>
            @endforeach
        </div>
    </section>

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
