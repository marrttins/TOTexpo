@extends('admin.layout')
@section('title', 'Events')
@section('page_title', 'Manage TOTEXPO Events')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
        <p style="margin:0; color:var(--muted);">Create, edit, or delete events displayed in "Our Events" and their detail pages.</p>
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary">+ Add Event</a>
    </div>

    <div class="grid-3">
        @foreach($events as $event)
            <div class="card mb-0" style="padding:16px; display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <div style="position:relative; height:170px; overflow:hidden; border-radius:10px; background:var(--metis-subtle); margin-bottom:12px;">
                        <img src="{{ asset($event->image_path) }}" alt="{{ $event->title }}" style="width:100%; height:100%; object-fit:cover;">
                        <span class="badge" style="position:absolute; top:8px; left:8px; background:rgba(24,24,27,0.84); color:#fff;">{{ $event->category }}</span>
                    </div>
                    <strong style="display:block; font-size:16px; margin-bottom:4px;">{{ $event->title }}</strong>
                    <div style="font-size:12px; color:var(--metis-accent); font-weight:600; margin-bottom:4px;">
                        {{ $event->date_label }} {{ $event->time_label ? '• ' . $event->time_label : '' }}
                    </div>
                    <p style="font-size:13px; color:var(--metis-muted); margin-bottom:10px;">{{ \Illuminate\Support\Str::limit($event->summary, 110) }}</p>
                    <div style="font-size:12px; margin-bottom:12px;">
                        <a href="{{ route('events.show', $event->slug) }}" target="_blank" style="color:var(--metis-accent); text-decoration:none;">
                            <i class="bi bi-box-arrow-up-right"></i> /events/{{ $event->slug }}
                        </a>
                    </div>
                </div>

                <div style="display:flex; gap:8px;">
                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-outline btn-sm" style="flex:1;">Edit</a>
                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Delete this event?')" style="flex:1; margin:0;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm w-100">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection
