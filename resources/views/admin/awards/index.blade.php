@extends('admin.layout')
@section('title', 'TOT Awards')
@section('page_title', 'Manage TOT Award Categories')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
        <p style="margin:0; color:var(--muted);">Manage award categories, sectors, and honorees.</p>
        <a href="{{ route('admin.awards.create') }}" class="btn btn-primary">+ Add Award Category</a>
    </div>
    <div class="card">
        <table>
            <thead><tr><th>Category Name</th><th>Sector</th><th>Past Winner / Status</th><th>Year</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($awards as $award)
                    <tr>
                        <td><strong>{{ $award->name }}</strong></td>
                        <td><span class="badge">{{ $award->sector }}</span></td>
                        <td>{{ $award->past_winner }}</td>
                        <td>{{ $award->year }}</td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('admin.awards.edit', $award) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.awards.destroy', $award) }}" onsubmit="return confirm('Delete award category?')">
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
