@extends('admin.layout')
@section('title', 'Agenda Sessions')
@section('page_title', 'Manage Agenda & Schedule')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
        <p style="margin:0; color:var(--muted);">Manage conference sessions, tracks, and stages.</p>
        <a href="{{ route('admin.sessions.create') }}" class="btn btn-primary">+ Add Session</a>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>Time</th><th>Title</th><th>Track</th><th>Speaker(s)</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($sessions as $session)
                    <tr>
                        <td style="white-space:nowrap; color:var(--orange); font-weight:700;">{{ $session->start_time }} - {{ $session->end_time }}</td>
                        <td><strong>{{ $session->title }}</strong></td>
                        <td><span class="badge">{{ $session->track }}</span></td>
                        <td>{{ $session->speaker_name }}</td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('admin.sessions.edit', $session) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.sessions.destroy', $session) }}" onsubmit="return confirm('Delete session?')">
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
