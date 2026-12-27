@extends('admin.layout')
@section('title', 'Event Videos')
@section('page_title', 'Manage Previous Program & Event Videos')

@section('content')
    <div class="card">
        <h5 class="fw-bold mb-1">Add New YouTube Video</h5>
        <p class="small text-secondary mb-3">Paste any YouTube video link (e.g. <code>https://youtu.be/...</code> or <code>https://www.youtube.com/watch?v=...</code>) to display it on the Homepage &amp; Gallery.</p>

        <form method="POST" action="{{ route('admin.videos.store') }}">
            @csrf
            <div class="grid-4" style="align-items:end;">
                <div class="form-group mb-0">
                    <label class="form-label">Video Title *</label>
                    <input class="form-control" type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. TOTEXPO 2026 Highlights">
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">YouTube URL *</label>
                    <input class="form-control" type="text" name="youtube_url" value="{{ old('youtube_url') }}" required placeholder="https://youtu.be/...">
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Category / Label</label>
                    <input class="form-control" type="text" name="category" value="{{ old('category', 'Previous Program & Event') }}" placeholder="Previous Program & Event">
                </div>
                <div class="d-flex gap-2">
                    <div class="form-group mb-0" style="width:84px;">
                        <label class="form-label">Order</label>
                        <input class="form-control" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0">
                    </div>
                    <button type="submit" class="btn btn-primary" style="flex:1; align-self:flex-end;">+ Add Video</button>
                </div>
            </div>
        </form>
    </div>

    <div class="grid-2">
        @forelse($videos as $video)
            <div class="card mb-0" style="padding:16px;">
                <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:10px; background:#000; margin-bottom:12px;">
                    <iframe
                        src="https://www.youtube.com/embed/{{ $video->youtube_id }}"
                        title="{{ $video->title }}"
                        style="position:absolute; top:0; left:0; width:100%; height:100%; border:0;"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        loading="lazy"></iframe>
                </div>
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <span class="badge bg-primary-subtle text-primary mb-1">{{ $video->category }}</span>
                        <h6 class="fw-bold mb-1">{{ $video->title }}</h6>
                        <div class="small text-secondary" style="word-break:break-all;">{{ $video->youtube_url }}</div>
                    </div>
                    <span class="small text-secondary">#{{ $video->sort_order }}</span>
                </div>
                <form method="POST" action="{{ route('admin.videos.destroy', $video) }}" onsubmit="return confirm('Delete this video?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm w-100">
                        <i class="bi bi-trash"></i> Delete Video
                    </button>
                </form>
            </div>
        @empty
            <div class="card">
                <p class="mb-0 text-secondary">No event videos added yet.</p>
            </div>
        @endforelse
    </div>
@endsection
