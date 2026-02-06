@extends('layouts.admin')

@section('title', 'User Reports')

@section('content')
<div class="section-intro" style="margin-bottom: 3rem;">
    <p style="color: var(--primary); font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.15em; display: flex; align-items: center; gap: 0.6rem;">
        <i data-lucide="activity" style="width: 16px; height: 16px;"></i>
        Incident Monitoring System
    </p>
    <h2 style="font-weight: 800; margin-top: 0.5rem;">Live Mobile Reports</h2>
</div>

<style>
    /* Premium Table Styling */
    .reports-table { width: 100%; border-collapse: separate; border-spacing: 0; }
    .reports-table th {
        text-align: left; padding: 1.5rem 2rem; color: var(--text-muted); font-weight: 700;
        font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em;
        border-bottom: 1px solid var(--border); background: rgba(255, 255, 255, 0.3);
    }
    .reports-table td {
        padding: 1.75rem 2rem; border-bottom: 1px solid var(--border); vertical-align: middle;
        transition: all 0.4s ease; background: rgba(255, 255, 255, 0.4);
    }
    .reports-table tr:last-child td { border-bottom: none; }
    .reports-table tr { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
    .reports-table tr:not(.empty-row):hover td { background: rgba(255, 255, 255, 0.8); }
    .reports-table tr:not(.empty-row):hover {
        transform: scale(1.002) translateY(-2px); z-index: 10; position: relative;
        box-shadow: 0 15px 40px -15px rgba(0, 0, 0, 0.08);
    }

    /* Avatar & Badges */
    .user-avatar-premium {
        width: 48px; height: 48px; background: var(--accent-gradient); border-radius: 16px;
        display: flex; align-items: center; justify-content: center; font-weight: 800;
        color: white; font-size: 1.1rem; box-shadow: 0 8px 20px -5px rgba(99, 102, 241, 0.4);
        border: 2px solid white; text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .badge-report {
        padding: 0.6rem 1.4rem; border-radius: 12px; font-size: 0.7rem; font-weight: 800;
        display: inline-flex; align-items: center; gap: 0.6rem; letter-spacing: 0.05em;
        text-transform: uppercase; border: 1px solid transparent; transition: all 0.3s ease;
    }
    .badge-emergency { background: rgba(239, 68, 68, 0.08); color: #dc2626; border-color: rgba(239, 68, 68, 0.1); }
    .badge-security { background: rgba(99, 102, 241, 0.08); color: #4f46e5; border-color: rgba(99, 102, 241, 0.1); }
    .badge-medical { background: rgba(13, 148, 136, 0.08); color: #0d9488; border-color: rgba(13, 148, 136, 0.1); }
    .badge-general { background: rgba(100, 116, 139, 0.08); color: #475569; border-color: rgba(100, 116, 139, 0.1); }

    /* Action Buttons */
    .details-link {
        padding: 0.75rem 1.75rem; border-radius: 14px; background: white; color: var(--text);
        text-decoration: none; font-weight: 700; font-size: 0.85rem; border: 1px solid var(--border);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); display: inline-flex;
        align-items: center; gap: 0.75rem; box-shadow: 0 4px 12px -2px rgba(0, 0, 0, 0.04);
    }
    .details-link:hover { background: var(--text); color: white; border-color: var(--text); transform: translateY(-3px); }

    .delete-action {
        width: 44px; height: 44px; border-radius: 14px; background: rgba(239, 68, 68, 0.05);
        color: #ef4444; display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid rgba(239, 68, 68, 0.1); transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
    }
    .delete-action:hover { background: #ef4444; color: white; transform: translateY(-3px) rotate(5deg); }

    @keyframes fadeInSlide { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    .animate-row { animation: fadeInSlide 0.6s ease-out forwards; }
</style>

<div class="card" style="padding: 0; overflow: hidden; border-radius: 2.5rem; background: var(--glass-bg); backdrop-filter: blur(24px); border: 1px solid var(--glass-border); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);">
    <table class="reports-table">
        <thead>
            <tr>
                <th style="padding-left: 2rem;">Reporter</th>
                <th>Incident Details</th>
                <th>Category</th>
                <th>Location</th>
                <th style="text-align: right; padding-right: 2rem;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($firebaseIncidents ?? [] as $id => $report)
            <tr class="animate-row" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                <td style="padding-left: 2rem;">
                    <div style="display: flex; align-items: center; gap: 1.25rem;">
                        <div class="user-avatar-premium">
                            {{ substr($report['userId'] ?? 'U', 0, 1) }}
                        </div>
                        <div>
                            <div style="font-weight: 700; color: var(--text); font-size: 0.9rem; font-family: monospace;">
                                {{ substr($report['userId'] ?? 'Anonymous', 0, 8) }}
                            </div>
                            <div style="font-size: 0.7rem; color: #059669; font-weight: 700; display: flex; align-items: center; gap: 0.3rem;">
                                <i data-lucide="shield-check" style="width: 10px; height: 10px;"></i> Verified App
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <div style="font-weight: 600; color: var(--text); max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        {{ $report['description'] ?? 'No Description' }}
                    </div>
                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.2rem;">
                        <i data-lucide="clock" style="width: 12px; height: 12px; display: inline-block; vertical-align: middle;"></i>
                        {{ $report['timestamp'] ?? 'N/A' }}
                    </div>
                </td>
                <td>
                    <span class="badge-report badge-{{ strtolower($report['type'] ?? 'general') }}">
                        <i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i>
                        {{ strtoupper($report['type'] ?? 'GENERAL') }}
                    </span>
                </td>
                <td>
                    <div style="display: flex; flex-direction: column; gap: 0.3rem;">
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $report['latitude'] }},{{ $report['longitude'] }}" target="_blank" style="text-decoration: none; color: var(--primary); font-weight: 700; font-size: 0.85rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i data-lucide="map-pin" style="width: 14px; height: 14px;"></i> View Map
                        </a>
                        <div style="font-family: monospace; font-size: 0.75rem; color: var(--text-muted);">
                            {{ number_format($report['latitude'], 4) }}, {{ number_format($report['longitude'], 4) }}
                        </div>
                    </div>
                </td>
                <td style="text-align: right; padding-right: 2rem;">
                    <div style="display: flex; align-items: center; justify-content: flex-end; gap: 0.8rem;">
                        <a href="{{ route('admin.reports.show', $id) }}" class="details-link">
                            <span>Details</span>
                            <i data-lucide="chevron-right" style="width: 16px; height: 16px;"></i>
                        </a>
                        
                        <form action="{{ route('admin.reports.destroy', $id) }}" method="POST" onsubmit="return confirm('Delete this report from the cloud?')" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-action" title="Delete Report">
                                <i data-lucide="trash-2" style="width: 18px; height: 18px;"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr class="empty-row">
                <td colspan="5" style="padding: 6rem 2rem; text-align: center;">
                    <div style="text-align: center;">
                        <div style="width: 80px; height: 80px; background: white; border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; color: var(--text-muted); box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.08);">
                            <i data-lucide="cloud-off" style="width: 40px; height: 40px; color: var(--primary);"></i>
                        </div>
                        <h3 style="font-size: 1.5rem; font-weight: 800; color: var(--text);">Cloud is Empty</h3>
                        <p style="color: var(--text-muted);">Waiting for new mobile reports from students.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection