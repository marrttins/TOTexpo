@extends('admin.layout')
@section('title', $speaker->exists ? 'Edit Speaker' : 'Add Speaker')
@section('page_title', $speaker->exists ? 'Edit Speaker' : 'Add New Speaker')
@section('content')
    <div class="card" style="max-width:780px;">
        <form method="POST" action="{{ $speaker->exists ? route('admin.speakers.update', $speaker) : route('admin.speakers.store') }}" enctype="multipart/form-data">
            @csrf
            @if($speaker->exists) @method('PUT') @endif

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input class="form-control" type="text" name="name" value="{{ old('name', $speaker->name) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Title / Role *</label>
                    <input class="form-control" type="text" name="title" value="{{ old('title', $speaker->title) }}" required>
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Organization *</label>
                    <input class="form-control" type="text" name="organization" value="{{ old('organization', $speaker->organization) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select class="form-control" name="category" required>
                        @foreach(['keynote' => 'Keynote', 'speaker' => 'Speaker', 'panelist' => 'Panelist', 'guest' => 'Special Guest'] as $k => $lbl)
                            <option value="{{ $k }}" {{ old('category', $speaker->category) === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Bio</label>
                <textarea class="form-control" name="bio" rows="3">{{ old('bio', $speaker->bio) }}</textarea>
            </div>
            <div class="grid-3">
                <div class="form-group">
                    <label class="form-label">Portrait Image (JPG, PNG, WEBP)</label>
                    @if($speaker->image_path)
                        <img src="{{ asset($speaker->image_path) }}" alt="" style="height:64px; border-radius:8px; display:block; margin-bottom:8px;">
                    @endif
                    <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                    <div style="font-size:11px; color:var(--metis-muted); margin-top:6px;">
                        Recommended size: <strong>800 &times; 840 px</strong> (4:4.2 portrait ratio, min 400 &times; 420 px, max 5 MB).
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Sort Order</label>
                    <input class="form-control" type="number" name="sort_order" value="{{ old('sort_order', $speaker->sort_order ?? 0) }}">
                </div>
                <div class="form-group" style="display:flex; align-items:center; padding-top:24px;">
                    <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $speaker->is_featured) ? 'checked' : '' }}>
                        <span>Feature on Home Page</span>
                    </label>
                </div>
            </div>
            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-primary">Save Speaker</button>
                <a href="{{ route('admin.speakers.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
