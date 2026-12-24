@extends('admin.layout')
@section('title', 'Support & Inquiries')
@section('page_title', 'Support & Partnership Inquiries')
@section('content')
    <div class="card">
        <table>
            <thead><tr><th>Sender</th><th>Type</th><th>Message</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($inquiries as $inq)
                    <tr>
                        <td>
                            <strong>{{ $inq->name }}</strong><br>
                            <span style="font-size:12px; color:var(--muted);">{{ $inq->email }} {{ $inq->phone ? '• '.$inq->phone : '' }}</span><br>
                            <span style="font-size:12px; color:var(--gold);">{{ $inq->organization }}</span>
                        </td>
                        <td><span class="badge">{{ strtoupper($inq->inquiry_type) }}</span></td>
                        <td style="max-width:360px; font-size:13px; color:var(--muted);">{{ $inq->message }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.inquiries.status', $inq) }}">
                                @csrf @method('PATCH')
                                <select class="form-control" name="status" onchange="this.form.submit()" style="padding:5px 8px; font-size:12px;">
                                    @foreach(['new', 'replied', 'archived'] as $s)
                                        <option value="{{ $s }}" {{ $inq->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.inquiries.destroy', $inq) }}" onsubmit="return confirm('Delete inquiry?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="color:var(--muted);">No inquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top:16px;">{{ $inquiries->links() }}</div>
    </div>
@endsection
