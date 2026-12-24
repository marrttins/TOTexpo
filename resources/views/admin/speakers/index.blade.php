@extends('admin.layout')
@section('title', 'Speakers')
@section('page_title', 'Manage Speakers')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
        <p style="margin:0; color:var(--muted);">Add, edit, or reorder keynote speakers and panelists.</p>
        <a href="{{ route('admin.speakers.create') }}" class="btn btn-primary">+ Add Speaker</a>
    </div>

    <div class="grid-4">
        @foreach($speakers as $speaker)
            <div class="card mb-0" style="padding:16px; display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <div style="position:relative; aspect-ratio:4/3.8; overflow:hidden; border-radius:10px; background:var(--metis-subtle); margin-bottom:12px;">
                        <img src="{{ asset($speaker->image_path) }}" alt="{{ $speaker->name }}" style="width:100%; height:100%; object-fit:cover; object-position:top center;">
                        <span class="badge" style="position:absolute; top:8px; left:8px; background:rgba(24,24,27,0.82); color:#fff;">{{ strtoupper($speaker->category) }}</span>
                        @if($speaker->is_featured)
                            <span class="badge" style="position:absolute; top:8px; right:8px; background:#2563eb; color:#fff;">Featured</span>
                        @endif
                    </div>
                    <strong style="display:block; font-size:15px; margin-bottom:2px;">{{ $speaker->name }}</strong>
                    <div style="font-size:12px; font-weight:600; color:var(--metis-accent); margin-bottom:2px;">{{ $speaker->title }}</div>
                    <div style="font-size:12px; color:var(--metis-muted); margin-bottom:8px;">{{ $speaker->organization }}</div>
                    <div style="font-size:11px; color:var(--metis-muted); margin-bottom:12px;">Sort Order: {{ $speaker->sort_order }}</div>
                </div>

                <div style="display:flex; gap:8px;">
                    <a href="{{ route('admin.speakers.edit', $speaker) }}" class="btn btn-outline btn-sm" style="flex:1;">Edit</a>
                    <form method="POST" action="{{ route('admin.speakers.destroy', $speaker) }}" onsubmit="return confirm('Delete speaker?')" style="flex:1; margin:0;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm w-100">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection
