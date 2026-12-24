@extends('admin.layout')
@section('title', $sponsor->exists ? 'Edit Sponsor' : 'Add Sponsor')
@section('page_title', $sponsor->exists ? 'Edit Sponsor' : 'Add New Sponsor')
@section('content')
    <div class="card" style="max-width:680px;">
        <form method="POST" action="{{ $sponsor->exists ? route('admin.sponsors.update', $sponsor) : route('admin.sponsors.store') }}" enctype="multipart/form-data">
            @csrf
            @if($sponsor->exists) @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Sponsor / Partner Name *</label>
                <input class="form-control" type="text" name="name" value="{{ old('name', $sponsor->name) }}" required>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Tier *</label>
                    <select class="form-control" name="tier" required>
                        @foreach(['headline' => 'Headline / Regulatory', 'platinum' => 'Platinum', 'gold' => 'Gold', 'partner' => 'Partner', 'media' => 'Media'] as $k => $lbl)
                            <option value="{{ $k }}" {{ old('tier', $sponsor->tier) === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Sort Order</label>
                    <input class="form-control" type="number" name="sort_order" value="{{ old('sort_order', $sponsor->sort_order ?? 0) }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Website URL</label>
                <input class="form-control" type="text" name="website_url" value="{{ old('website_url', $sponsor->website_url) }}" placeholder="https://...">
            </div>
            <div class="form-group">
                <label class="form-label">Logo Image (JPG, PNG, WEBP) {{ $sponsor->exists ? '' : '*' }}</label>
                @if($sponsor->logo_path)
                    <img src="{{ asset($sponsor->logo_path) }}" alt="" style="height:56px; background:#fff; padding:6px; border-radius:6px; display:block; margin-bottom:8px;">
                @endif
                <input class="form-control" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp" {{ $sponsor->exists ? '' : 'required' }}>
            </div>
            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-primary">Save Sponsor</button>
                <a href="{{ route('admin.sponsors.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
