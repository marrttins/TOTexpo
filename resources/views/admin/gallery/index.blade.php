@extends('admin.layout')
@section('title', 'Event Gallery')
@section('page_title', 'Manage Event Gallery & Categories')

@section('content')
    <!-- MANAGE GALLERY CATEGORIES -->
    <div class="card">
        <h5 class="fw-bold mb-1">Gallery Categories</h5>
        <p class="small text-secondary mb-3">Create category titles (e.g. <strong>TOTEXPO 2026</strong>, <strong>TOTEXPO Award</strong>) or rename existing categories.</p>

        <form method="POST" action="{{ route('admin.gallery.categories.store') }}" class="mb-4">
            @csrf
            <div class="grid-3" style="align-items:end;">
                <div class="form-group mb-0">
                    <label class="form-label">New Category Title *</label>
                    <input class="form-control" type="text" name="title" required placeholder="e.g. TOTEXPO 2026, TOTEXPO Award">
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Sort Order</label>
                    <input class="form-control" type="number" name="sort_order" value="0" min="0">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary w-100">+ Create Category</button>
                </div>
            </div>
        </form>

        <div class="grid-2" style="gap:12px;">
            @foreach($categories as $cat)
                <div style="background:var(--metis-subtle); border:1px solid var(--metis-border); border-radius:10px; padding:12px;">
                    <form method="POST" action="{{ route('admin.gallery.categories.update', $cat) }}" class="d-flex gap-2 align-items-center flex-wrap">
                        @csrf @method('PUT')
                        <input class="form-control" type="text" name="title" value="{{ $cat->title }}" required style="flex:1; min-width:150px;">
                        <input class="form-control" type="number" name="sort_order" value="{{ $cat->sort_order }}" style="width:72px;" title="Order">
                        <button type="submit" class="btn btn-outline btn-sm">Rename</button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="deleteGalleryCat('{{ route('admin.gallery.categories.destroy', $cat) }}')">Delete</button>
                    </form>
                    <div class="small text-secondary mt-1">{{ $cat->items_count }} photo(s) &bull; slug: <code>{{ $cat->slug }}</code></div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- UPLOAD NEW GALLERY PHOTO -->
    <div class="card">
        <h5 class="fw-bold mb-3">Upload New Gallery Photo</h5>
        <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="grid-4" style="align-items:end;">
                <div class="form-group mb-0">
                    <label class="form-label">Caption / Title *</label>
                    <input class="form-control" type="text" name="title" required placeholder="e.g. Keynote Stage Moment">
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Category *</label>
                    <select class="form-control" name="gallery_category_id" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Photo (JPG, PNG, WEBP) *</label>
                    <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary w-100">Upload Photo</button>
                </div>
            </div>
        </form>
    </div>

    <!-- GALLERY PHOTOS GRID -->
    <div class="grid-3">
        @foreach($items as $item)
            <div class="card mb-0" style="padding:14px;">
                <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" style="width:100%; height:190px; object-fit:cover; border-radius:10px; margin-bottom:12px;">
                <form method="POST" action="{{ route('admin.gallery.update', $item) }}" style="margin-bottom:8px;">
                    @csrf @method('PUT')
                    <input class="form-control mb-2" type="text" name="title" value="{{ $item->title }}" style="font-size:13px;" required>
                    <div class="d-flex gap-2">
                        <select class="form-control" name="gallery_category_id" style="font-size:12px;" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ ($item->gallery_category_id === $cat->id || $item->category === $cat->title) ? 'selected' : '' }}>
                                    {{ $cat->title }}
                                </option>
                            @endforeach
                        </select>
                        <input class="form-control" type="number" name="sort_order" value="{{ $item->sort_order }}" style="width:70px; font-size:12px;">
                        <button type="submit" class="btn btn-outline btn-sm">Save</button>
                    </div>
                </form>
                <form method="POST" action="{{ route('admin.gallery.destroy', $item) }}" onsubmit="return confirm('Delete photo?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm w-100">Delete Photo</button>
                </form>
            </div>
        @endforeach
    </div>

    <form id="deleteGalleryCatForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
    <script>
        function deleteGalleryCat(url) {
            if (!confirm('Delete this category? Photos inside will remain in the gallery.')) return;
            const form = document.getElementById('deleteGalleryCatForm');
            form.action = url;
            form.submit();
        }
    </script>
@endsection
