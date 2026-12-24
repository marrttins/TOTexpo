@extends('admin.layout')
@section('title', 'Event Gallery')
@section('page_title', 'Manage Event Gallery')
@section('content')
    <div class="card">
        <h3 style="margin-top:0; color:var(--orange);">Upload New Gallery Photo</h3>
        <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="grid-4" style="align-items:end;">
                <div class="form-group" style="margin:0;">
                    <label class="form-label">Caption / Title *</label>
                    <input class="form-control" type="text" name="title" required placeholder="e.g. Keynote Stage Moment">
                </div>
                <div class="form-group" style="margin:0;">
                    <label class="form-label">Category *</label>
                    <input class="form-control" type="text" name="category" value="Conference" required>
                </div>
                <div class="form-group" style="margin:0;">
                    <label class="form-label">Photo *</label>
                    <input class="form-control" type="file" name="image" accept="image/*" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Upload Photo</button>
                </div>
            </div>
        </form>
    </div>

    <div class="grid-3">
        @foreach($items as $item)
            <div class="card" style="padding:14px; margin:0;">
                <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" style="width:100%; height:190px; object-fit:cover; border-radius:10px; margin-bottom:12px;">
                <form method="POST" action="{{ route('admin.gallery.update', $item) }}" style="margin-bottom:8px;">
                    @csrf @method('PUT')
                    <input class="form-control" type="text" name="title" value="{{ $item->title }}" style="margin-bottom:8px; font-size:13px;">
                    <div style="display:flex; gap:8px;">
                        <input class="form-control" type="text" name="category" value="{{ $item->category }}" style="font-size:12px;">
                        <input class="form-control" type="number" name="sort_order" value="{{ $item->sort_order }}" style="width:70px; font-size:12px;">
                        <button type="submit" class="btn btn-outline btn-sm">Save</button>
                    </div>
                </form>
                <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" onsubmit="return confirm('Delete photo?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" style="width:100%;">Delete Photo</button>
                </form>
            </div>
        @endforeach
    </div>
@endsection
