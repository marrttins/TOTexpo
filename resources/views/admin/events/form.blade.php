@extends('admin.layout')
@section('title', $event->exists ? 'Edit Event' : 'Add Event')
@section('page_title', $event->exists ? 'Edit Event: ' . $event->title : 'Create New Event')
@section('content')
    <div class="card" style="max-width:860px;">
        <form method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" enctype="multipart/form-data">
            @csrf
            @if($event->exists) @method('PUT') @endif

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Event Title *</label>
                    <input class="form-control" type="text" name="title" value="{{ old('title', $event->title) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">URL Slug (auto-generated if blank)</label>
                    <input class="form-control" type="text" name="slug" value="{{ old('slug', $event->slug) }}" placeholder="e.g. executive-fireside-chat">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Subtitle / Theme Question</label>
                <input class="form-control" type="text" name="subtitle" value="{{ old('subtitle', $event->subtitle) }}">
            </div>

            <div class="grid-3">
                <div class="form-group">
                    <label class="form-label">Category / Tag *</label>
                    <input class="form-control" type="text" name="category" value="{{ old('category', $event->category ?? 'TOTCE 2027') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Date Label *</label>
                    <input class="form-control" type="text" name="date_label" value="{{ old('date_label', $event->date_label ?? 'July 23, 2027') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Time Label</label>
                    <input class="form-control" type="text" name="time_label" value="{{ old('time_label', $event->time_label) }}" placeholder="e.g. 9:00 AM – 4:00 PM">
                </div>
            </div>

            <div class="grid-3">
                <div class="form-group">
                    <label class="form-label">Venue *</label>
                    <input class="form-control" type="text" name="venue" value="{{ old('venue', $event->venue ?? 'Oriental Hotel, Lekki, Lagos') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Accent Color</label>
                    <input class="form-control" type="text" name="accent_color" value="{{ old('accent_color', $event->accent_color ?? '#F97316') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Sort Order</label>
                    <input class="form-control" type="number" name="sort_order" value="{{ old('sort_order', $event->sort_order ?? 0) }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Short Card Summary *</label>
                <textarea class="form-control" name="summary" rows="2" required>{{ old('summary', $event->summary) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Introduction / Full Description *</label>
                <textarea class="form-control" name="description" rows="5" required>{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Why Be a Part? / Key Highlights (One bullet per line)</label>
                <textarea class="form-control" name="highlights" rows="4">{{ old('highlights', $event->highlights) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Value Proposition</label>
                <textarea class="form-control" name="value_proposition" rows="3">{{ old('value_proposition', $event->value_proposition) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">External Event Website URL (Optional)</label>
                <input class="form-control" type="text" name="external_url" value="{{ old('external_url', $event->external_url) }}" placeholder="e.g. https://www.titansoftechawards.com">
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Main Event Image (JPG, PNG, WEBP)</label>
                    @if($event->image_path)
                        <img src="{{ asset($event->image_path) }}" alt="" style="height:90px; border-radius:8px; display:block; margin-bottom:8px;">
                    @endif
                    <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                    <div style="font-size:12px; color:var(--muted); margin-top:6px;">
                        Recommended size: <strong>1200 &times; 675 px</strong> (16:9 landscape, max 6 MB) &mdash; fits event cards &amp; page banner cleanly.
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Add Gallery Images (JPG, PNG, WEBP)</label>
                    <input class="form-control" type="file" name="gallery_images[]" accept=".jpg,.jpeg,.png,.webp" multiple>
                    <div style="font-size:12px; color:var(--muted); margin-top:6px;">
                        Recommended size: <strong>1200 &times; 800 px</strong> (3:2 landscape, max 6 MB each). Upload one or more additional photos for this event's gallery section.
                    </div>
                </div>
            </div>

            @if($event->exists && $event->galleryImages->count())
                <div class="form-group">
                    <label class="form-label">Current Event Gallery ({{ $event->galleryImages->count() }})</label>
                    <div class="grid-4" style="gap:12px;">
                        @foreach($event->galleryImages as $gImg)
                            <div style="background:#07090f; border:1px solid var(--border); border-radius:10px; padding:8px; text-align:center;">
                                <img src="{{ asset($gImg->image_path) }}" alt="" style="width:100%; height:90px; object-fit:cover; border-radius:6px; margin-bottom:8px;">
                                <button type="button" class="btn btn-danger btn-sm" style="width:100%;" onclick="deleteEventGallery('{{ route('admin.events.gallery.destroy', [$event, $gImg]) }}')">Delete</button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-primary">Save Event</button>
                <a href="{{ route('admin.events.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>

    <form id="deleteEventGalleryForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
    <script>
        function deleteEventGallery(url) {
            if (!confirm('Delete this gallery image?')) return;
            const form = document.getElementById('deleteEventGalleryForm');
            form.action = url;
            form.submit();
        }
    </script>
@endsection
