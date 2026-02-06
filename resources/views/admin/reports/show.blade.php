@extends('layouts.admin')

@section('title', 'Report Details')

@section('content')
<div class="card" style="max-width: 900px; margin: 2rem auto; border-radius: 2.5rem; padding: 4rem; background: var(--glass-bg); backdrop-filter: blur(24px); border: 1px solid var(--glass-border); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08); position: relative; overflow: hidden;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 6px; background: var(--accent-gradient);"></div>
    
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4rem;">
        <div>
            <p style="color: var(--primary); font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.15em; margin-bottom: 0.5rem;">Firebase Case Detail</p>
            <h2 style="font-weight: 800; color: var(--text); font-size: 2.25rem; letter-spacing: -0.02em;">
                {{ strtoupper($report['type'] ?? 'INCIDENT') }}
            </h2>
            <div style="display: flex; align-items: center; gap: 1rem; margin-top: 1rem; color: var(--text-muted); font-size: 0.95rem;">
                <i data-lucide="clock" style="width: 16px; height: 16px;"></i>
                Reported: {{ $report['timestamp'] ?? 'Unknown' }}
            </div>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('admin.reports.index') }}" class="details-link" style="background: white;">
                <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i>
                Back to List
            </a>
            <form action="{{ route('admin.reports.destroy', $id) }}" method="POST" onsubmit="return confirm('Delete this report from Firebase permanently?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-action" style="width: auto; padding: 0 1.5rem; gap: 0.5rem;">
                    <i data-lucide="trash-2" style="width: 18px; height: 18px;"></i>
                    <span>Delete Case</span>
                </button>
            </form>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 4rem;">
        <div style="background: rgba(255, 255, 255, 0.5); padding: 2rem; border-radius: 2rem; border: 1px solid var(--border);">
            <div style="width: 40px; height: 40px; background: var(--accent-gradient); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; margin-bottom: 1.5rem;">
                <i data-lucide="user" style="width: 20px; height: 20px;"></i>
            </div>
            <h3 style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Reporter UID</h3>
            <div style="font-family: monospace; font-weight: 700; color: var(--text); font-size: 1rem; word-break: break-all;">{{ $report['userId'] ?? 'N/A' }}</div>
        </div>
        
        <div style="background: rgba(255, 255, 255, 0.5); padding: 2rem; border-radius: 2rem; border: 1px solid var(--border);">
            <div style="width: 40px; height: 40px; background: #0f172a; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; margin-bottom: 1.5rem;">
                <i data-lucide="map-pin" style="width: 20px; height: 20px;"></i>
            </div>
            <h3 style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Coordinates</h3>
            <div style="font-weight: 700; color: var(--text); font-size: 1.1rem;">
                {{ $report['latitude'] }}, {{ $report['longitude'] }}
            </div>
            <a href="https://www.google.com/maps/search/?api=1&query={{ $report['latitude'] }},{{ $report['longitude'] }}" target="_blank" style="color: var(--primary); font-size: 0.8rem; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 0.4rem; margin-top: 0.5rem;">
                <i data-lucide="external-link" style="width: 14px; height: 14px;"></i>
                View on Google Maps
            </a>
        </div>
    </div>

    <div style="background: white; padding: 3rem; border-radius: 2rem; border: 1px solid var(--border); box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem;">
            <div style="width: 32px; height: 32px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="align-left" style="width: 16px; height: 16px; color: var(--text-muted);"></i>
            </div>
            <h3 style="font-size: 0.9rem; color: var(--text); font-weight: 700;">Incident Description</h3>
        </div>
        <p style="line-height: 1.8; color: var(--text); font-size: 1.1rem; font-weight: 500; white-space: pre-wrap;">{{ $report['description'] ?? 'No description provided.' }}</p>
    </div>
</div>
@endsection