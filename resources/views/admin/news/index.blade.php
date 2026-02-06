@extends('layouts.admin')

@section('title', 'News')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;">
    <div>
        <p style="color:var(--primary); font-weight:700; text-transform:uppercase;">Content</p>
        <h2 style="font-weight:800;">News Management</h2>
    </div>
    <a href="{{ route('admin.news.create') }}" class="btn" style="background:var(--accent-gradient); color:white; padding:0.8rem 1.2rem; border-radius:12px; text-decoration:none; font-weight:700;">Add News</a>
</div>

<div style="margin-bottom: 3rem; background: #fff1f1; padding: 1.5rem; border-radius: 16px; border: 1px solid #ffcccc;">
    <h3 style="font-weight:800; color: #d9534f; margin-bottom: 1rem;">Latest Crowdsourced Incidents</h3>
    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="text-align:left; color:#993333; font-weight:700; font-size:0.8rem; border-bottom: 2px solid #ffcccc;">
                <th style="padding: 0.5rem 0;">Type</th>
                <th>Description</th>
                <th>Location</th>
                <th>Reported At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($firebaseIncidents ?? [] as $id => $incident)
            <tr style="border-bottom:1px solid #ffcccc;">
                <td style="padding:1rem 0;"><span style="background:#d9534f; color:white; padding:4px 10px; border-radius:8px; font-size:0.75rem;">{{ $incident['type'] ?? 'Alert' }}</span></td>
                <td>{{ $incident['description'] ?? 'No details' }}</td>
                <td style="font-family: monospace; font-size: 0.85rem;">{{ $incident['latitude'] }}, {{ $incident['longitude'] }}</td>
                <td>{{ $incident['timestamp'] ?? 'Just now' }}</td>
            </tr>
            @empty
            <tr><td colspan="4" style="padding:2rem; text-align:center; color: #993333;">No mobile reports found in Firebase.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<h3 style="font-weight:800; margin-bottom: 1rem;">Official Campus News</h3>
<table style="width:100%; border-collapse:collapse;">
    <thead>
        <tr style="text-align:left; color:var(--text-muted); font-weight:700; font-size:0.8rem;">
            <th>Title</th>
            <th>Author</th>
            <th>Published</th>
            <th style="text-align:right;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($localNews as $item)
        <tr style="border-bottom:1px solid var(--border);">
            <td style="padding:1rem 0;">{{ $item->title }}</td>
            <td>{{ $item->user->name ?? 'System' }}</td>
            <td>{{ $item->published_at ? $item->published_at->format('M d, Y') : 'Draft' }}</td>
            <td style="text-align:right;">
                <a href="{{ route('admin.news.edit', $item) }}" class="action-btn" title="Edit"><i data-lucide="edit-3"></i></a>
                <form action="{{ route('admin.news.destroy', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this news item?')">
                    @csrf
                    @method('DELETE')
                    <button class="action-btn delete-btn" title="Delete"><i data-lucide="trash-2"></i></button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" style="padding:2rem; text-align:center;">No official news yet.</td></tr>
        @endforelse
    </tbody>
</table>

@if($localNews->hasPages())
<div style="margin-top:1.5rem;">{{ $localNews->links() }}</div>
@endif

@endsection