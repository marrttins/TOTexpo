@extends('admin.layout')
@section('title', 'Events')
@section('page_title', 'Manage TOTEXPO Events')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
        <p style="margin:0; color:var(--muted);">Create, edit, or delete events displayed in "Our Events" and their detail pages.</p>
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary">+ Add Event</a>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>Image</th><th>Title &amp; Slug</th><th>Category</th><th>Date &amp; Time</th><th>Order</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($events as $event)
                    <tr>
                        <td><img src="{{ asset($event->image_path) }}" alt="" style="width:64px; height:44px; object-fit:cover; border-radius:8px;"></td>
                        <td>
                            <strong>{{ $event->title }}</strong><br>
                            <a href="{{ route('events.show', $event->slug) }}" target="_blank" style="font-size:12px; color:var(--orange);">/events/{{ $event->slug }}</a>
                        </td>
                        <td><span class="badge">{{ $event->category }}</span></td>
                        <td>{{ $event->date_label }}<br><span style="font-size:12px; color:var(--muted);">{{ $event->time_label }}</span></td>
                        <td>{{ $event->sort_order }}</td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Delete this event?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
