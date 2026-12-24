@extends('admin.layout')
@section('title', $session->exists ? 'Edit Session' : 'Add Session')
@section('page_title', $session->exists ? 'Edit Agenda Session' : 'Add Agenda Session')
@section('content')
    <div class="card" style="max-width:780px;">
        <form method="POST" action="{{ $session->exists ? route('admin.sessions.update', $session) : route('admin.sessions.store') }}">
            @csrf
            @if($session->exists) @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Session Title *</label>
                <input class="form-control" type="text" name="title" value="{{ old('title', $session->title) }}" required>
            </div>
            <div class="grid-3">
                <div class="form-group">
                    <label class="form-label">Track *</label>
                    <input class="form-control" type="text" name="track" value="{{ old('track', $session->track) }}" required placeholder="e.g. Keynote">
                </div>
                <div class="form-group">
                    <label class="form-label">Start Time *</label>
                    <input class="form-control" type="text" name="start_time" value="{{ old('start_time', $session->start_time) }}" required placeholder="10:00 AM">
                </div>
                <div class="form-group">
                    <label class="form-label">End Time *</label>
                    <input class="form-control" type="text" name="end_time" value="{{ old('end_time', $session->end_time) }}" required placeholder="10:45 AM">
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Speaker Name(s)</label>
                    <input class="form-control" type="text" name="speaker_name" value="{{ old('speaker_name', $session->speaker_name) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Speaker Role</label>
                    <input class="form-control" type="text" name="speaker_role" value="{{ old('speaker_role', $session->speaker_role) }}">
                </div>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Stage *</label>
                    <input class="form-control" type="text" name="stage" value="{{ old('stage', $session->stage ?? 'Main Ballroom, Oriental Hotel') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Sort Order</label>
                    <input class="form-control" type="number" name="sort_order" value="{{ old('sort_order', $session->sort_order ?? 0) }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="3">{{ old('description', $session->description) }}</textarea>
            </div>
            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-primary">Save Session</button>
                <a href="{{ route('admin.sessions.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
