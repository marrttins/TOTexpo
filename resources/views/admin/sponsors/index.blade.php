@extends('admin.layout')
@section('title', 'Sponsors')
@section('page_title', 'Manage Sponsors & Partner Logos')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px;">
        <p style="margin:0; color:var(--muted);">Upload sponsor logos, assign tiers, and manage partners shown on <a href="{{ route('expo') }}" target="_blank" style="color:var(--metis-accent);">/expo</a>.</p>
        <div style="display:flex; gap:10px;">
            <a href="{{ route('expo') }}" target="_blank" class="btn btn-outline">View /expo</a>
            <a href="{{ route('admin.sponsors.create') }}" class="btn btn-primary">+ Add Sponsor</a>
        </div>
    </div>

    <div class="card">
        <h6 class="fw-bold text-uppercase mb-3" style="font-size:12px; letter-spacing:0.06em; color:var(--metis-muted);">Quick Add Sponsor Logo</h6>
        <form method="POST" action="{{ route('admin.sponsors.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="grid-4" style="align-items:end;">
                <div class="form-group mb-0">
                    <label class="form-label">Name *</label>
                    <input class="form-control" type="text" name="name" required placeholder="e.g. MTN Nigeria">
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Tier *</label>
                    <select class="form-control" name="tier" required>
                        @foreach(['headline' => 'Headline / Regulatory', 'platinum' => 'Platinum', 'gold' => 'Gold', 'partner' => 'Partner', 'media' => 'Media'] as $k => $lbl)
                            <option value="{{ $k }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label class="form-label">Logo Image (JPG, PNG, WEBP) *</label>
                    <input class="form-control" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp" required>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary w-100">Upload &amp; Add</button>
                </div>
            </div>
        </form>
    </div>

    <div class="grid-4">
        @foreach($sponsors as $sponsor)
            <div class="card mb-0" style="padding:16px; display:flex; flex-direction:column; justify-content:space-between;">
                <div>
                    <div style="background:#ffffff; border:1px solid var(--metis-border); border-radius:10px; height:110px; display:flex; align-items:center; justify-content:center; padding:12px; margin-bottom:12px;">
                        <img src="{{ asset($sponsor->logo_path) }}" alt="{{ $sponsor->name }}" style="max-width:100%; max-height:82px; object-fit:contain;">
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                        <strong style="font-size:14px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $sponsor->name }}">{{ $sponsor->name }}</strong>
                        <span class="badge">{{ strtoupper($sponsor->tier) }}</span>
                    </div>
                    <div style="font-size:12px; color:var(--metis-muted); margin-bottom:12px;">Order: {{ $sponsor->sort_order }}</div>
                </div>

                <div style="display:flex; gap:8px;">
                    <a href="{{ route('admin.sponsors.edit', $sponsor) }}" class="btn btn-outline btn-sm" style="flex:1;">Edit</a>
                    <form method="POST" action="{{ route('admin.sponsors.destroy', $sponsor) }}" onsubmit="return confirm('Delete sponsor?')" style="flex:1; margin:0;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm w-100">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection
