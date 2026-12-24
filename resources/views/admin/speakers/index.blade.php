@extends('admin.layout')
@section('title', 'Speakers')
@section('page_title', 'Manage Speakers')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
        <p style="margin:0; color:var(--muted);">Add, edit, or reorder keynote speakers and panelists.</p>
        <a href="{{ route('admin.speakers.create') }}" class="btn btn-primary">+ Add Speaker</a>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>Photo</th><th>Name</th><th>Title &amp; Org</th><th>Category</th><th>Featured</th><th>Order</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($speakers as $speaker)
                    <tr>
                        <td><img src="{{ asset($speaker->image_path) }}" alt="" style="width:44px; height:44px; object-fit:cover; border-radius:8px;"></td>
                        <td><strong>{{ $speaker->name }}</strong></td>
                        <td>{{ $speaker->title }}<br><span style="font-size:12px; color:var(--muted);">{{ $speaker->organization }}</span></td>
                        <td><span class="badge">{{ strtoupper($speaker->category) }}</span></td>
                        <td>{{ $speaker->is_featured ? 'Yes' : 'No' }}</td>
                        <td>{{ $speaker->sort_order }}</td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('admin.speakers.edit', $speaker) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.speakers.destroy', $speaker) }}" onsubmit="return confirm('Delete speaker?')">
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
