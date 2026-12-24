@extends('admin.layout')
@section('title', 'Registrations')
@section('page_title', 'Manage Delegate & Exhibitor Registrations')
@section('content')
    <div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
        <form method="GET" action="{{ route('admin.registrations.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
            <select class="form-control" name="ticket_type" style="width:auto;">
                <option value="all">All Pass Types</option>
                @foreach(['delegate', 'vip', 'exhibitor', 'sponsor', 'awards_gala'] as $t)
                    <option value="{{ $t }}" {{ request('ticket_type') === $t ? 'selected' : '' }}>{{ strtoupper(str_replace('_', ' ', $t)) }}</option>
                @endforeach
            </select>
            <select class="form-control" name="status" style="width:auto;">
                <option value="all">All Statuses</option>
                @foreach(['confirmed', 'pending', 'cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <a href="{{ route('admin.registrations.export') }}" class="btn btn-primary btn-sm">Export CSV</a>
    </div>

    <div class="card">
        <table>
            <thead><tr><th>Ref Code</th><th>Name &amp; Contact</th><th>Organization</th><th>Pass Type</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($registrations as $reg)
                    <tr>
                        <td>
                            <strong style="font-family:monospace; color:var(--metis-accent);">{{ $reg->reference_code }}</strong><br>
                            <a href="{{ route('gate-pass.show', $reg->reference_code) }}" target="_blank" style="font-size:11px; color:var(--metis-muted); text-decoration:none;">
                                <i class="bi bi-upc-scan"></i> Gate Pass
                            </a>
                        </td>
                        <td><strong>{{ $reg->full_name }}</strong><br><span style="font-size:12px; color:var(--muted);">{{ $reg->email }} &bull; {{ $reg->phone }}</span></td>
                        <td>{{ $reg->organization }}<br><span style="font-size:12px; color:var(--muted);">{{ $reg->job_title }}</span></td>
                        <td><span class="badge">{{ strtoupper(str_replace('_', ' ', $reg->ticket_type)) }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.registrations.status', $reg) }}">
                                @csrf @method('PATCH')
                                <select class="form-control" name="status" onchange="this.form.submit()" style="padding:5px 8px; font-size:12px;">
                                    @foreach(['confirmed', 'pending', 'cancelled'] as $s)
                                        <option value="{{ $s }}" {{ $reg->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.registrations.destroy', $reg) }}" onsubmit="return confirm('Delete registration?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="color:var(--muted);">No registrations found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top:16px;">{{ $registrations->links() }}</div>
    </div>
@endsection
