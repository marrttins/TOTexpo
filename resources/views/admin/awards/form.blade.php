@extends('admin.layout')
@section('title', $award->exists ? 'Edit Award' : 'Add Award')
@section('page_title', $award->exists ? 'Edit Award Category' : 'Add Award Category')
@section('content')
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ $award->exists ? route('admin.awards.update', $award) : route('admin.awards.store') }}">
            @csrf
            @if($award->exists) @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Category Name *</label>
                <input class="form-control" type="text" name="name" value="{{ old('name', $award->name) }}" required>
            </div>
            <div class="grid-3">
                <div class="form-group">
                    <label class="form-label">Sector *</label>
                    <input class="form-control" type="text" name="sector" value="{{ old('sector', $award->sector) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Year *</label>
                    <input class="form-control" type="text" name="year" value="{{ old('year', $award->year ?? '2026') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Sort Order</label>
                    <input class="form-control" type="number" name="sort_order" value="{{ old('sort_order', $award->sort_order ?? 0) }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Past Winner / Honoree</label>
                <input class="form-control" type="text" name="past_winner" value="{{ old('past_winner', $award->past_winner) }}">
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="3">{{ old('description', $award->description) }}</textarea>
            </div>
            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-primary">Save Category</button>
                <a href="{{ route('admin.awards.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
