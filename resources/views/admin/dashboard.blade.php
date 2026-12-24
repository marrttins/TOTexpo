@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Conference Overview')

@section('content')
    <div class="grid-4 mb-4">
        <div class="card mb-0">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="small fw-semibold text-secondary text-uppercase">Registrations</span>
                <i class="bi bi-person-check text-primary fs-5"></i>
            </div>
            <div class="fs-2 fw-bold mb-1">{{ $stats['registrations'] }}</div>
            <a href="{{ route('admin.registrations.index') }}" class="small text-decoration-none">Manage &amp; Export &rarr;</a>
        </div>

        <div class="card mb-0">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="small fw-semibold text-secondary text-uppercase">New Inquiries</span>
                <i class="bi bi-envelope text-primary fs-5"></i>
            </div>
            <div class="fs-2 fw-bold mb-1">{{ $stats['inquiries'] }} <span class="fs-6 fw-normal text-secondary">/ {{ $stats['total_inquiries'] }}</span></div>
            <a href="{{ route('admin.inquiries.index') }}" class="small text-decoration-none">View Support Inbox &rarr;</a>
        </div>

        <div class="card mb-0">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="small fw-semibold text-secondary text-uppercase">Speakers</span>
                <i class="bi bi-mic text-primary fs-5"></i>
            </div>
            <div class="fs-2 fw-bold mb-1">{{ $stats['speakers'] }}</div>
            <a href="{{ route('admin.speakers.index') }}" class="small text-decoration-none">Edit Speakers &rarr;</a>
        </div>

        <div class="card mb-0">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="small fw-semibold text-secondary text-uppercase">Sponsors &amp; Gallery</span>
                <i class="bi bi-building text-primary fs-5"></i>
            </div>
            <div class="fs-2 fw-bold mb-1">{{ $stats['sponsors'] }} <span class="fs-6 fw-normal text-secondary">/ {{ $stats['gallery'] }}</span></div>
            <a href="{{ route('admin.sponsors.index') }}" class="small text-decoration-none">Manage Sponsors &rarr;</a>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Recent Registrations</h5>
                <a href="{{ route('admin.registrations.index') }}" class="btn btn-outline btn-sm">View All</a>
            </div>
            <table>
                <thead><tr><th>Name</th><th>Organization</th><th>Pass</th><th>Ref</th></tr></thead>
                <tbody>
                    @forelse($recentRegistrations as $reg)
                        <tr>
                            <td>{{ $reg->full_name }}</td>
                            <td>{{ $reg->organization }}</td>
                            <td><span class="badge">{{ strtoupper($reg->ticket_type) }}</span></td>
                            <td style="font-family:monospace;">{{ $reg->reference_code }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-secondary">No registrations yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Recent Inquiries</h5>
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline btn-sm">View All</a>
            </div>
            <table>
                <thead><tr><th>Name</th><th>Type</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($recentInquiries as $inq)
                        <tr>
                            <td>{{ $inq->name }}</td>
                            <td>{{ ucfirst($inq->inquiry_type) }}</td>
                            <td><span class="badge">{{ strtoupper($inq->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-secondary">No inquiries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
