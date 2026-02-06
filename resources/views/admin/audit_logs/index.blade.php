@extends('layouts.admin')

@section('title', 'Audit Logs')

@section('content')
<div style="margin-bottom: 1.5rem;">
    <h2 style="font-weight:800;">Audit Logs</h2>
    <p style="color:var(--text-muted);">Recent actions performed on user accounts and system events.</p>
</div>

<table style="width:100%; border-collapse:collapse;">
    <thead>
        <tr style="text-align:left; color:var(--text-muted); font-weight:700; font-size:0.8rem;">
            <th style="width:180px;">When</th>
            <th style="width:160px;">Actor</th>
            <th>Action</th>
            <th>Target</th>
            <th>Details</th>
        </tr>
    </thead>
    <tbody>
        @forelse($logs as $log)
        <tr style="border-bottom:1px solid var(--border);">
            <td style="padding:0.9rem 0;">{{ $log->created_at->format('M d, Y H:i') }}</td>
            <td>{{ $log->actor->name ?? 'System' }} ({{ $log->actor->email ?? '-' }})</td>
            <td style="font-weight:700;">{{ $log->action }}</td>
            <td>{{ $log->target->name ?? '-' }} ({{ $log->target->email ?? '-' }})</td>
            <td style="font-family:'JetBrains Mono', monospace; font-size:0.9rem;">{{ json_encode($log->metadata) }} {{ $log->message ? ' - '.$log->message : '' }}</td>
        </tr>
        @empty
        <tr><td colspan="5" style="padding:2rem; text-align:center;">No logs yet.</td></tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top:1rem;">{{ $logs->links() }}</div>
@endsection