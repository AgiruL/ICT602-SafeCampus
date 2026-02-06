@extends('layouts.admin')

@section('title', 'SafeCampus Admin')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; width: 100%; padding: 0 1rem;">
    
    {{-- Dynamic Status Banner --}}
    <div style="margin-bottom: 3rem; border-radius: 2rem; padding: 2rem; display: flex; justify-content: space-between; align-items: center; 
        @if($unresolvedIncidents > 0) 
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1) 0%, rgba(225, 29, 72, 0.05) 100%); border: 1px solid rgba(239, 68, 68, 0.2); color: #ef4444;
        @else 
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.05) 100%); border: 1px solid rgba(16, 185, 129, 0.2); color: #10b981;
        @endif animation: fadeInUp 0.8s ease-out both;">
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            <div style="width: 15px; height: 15px; border-radius: 50%; background: currentColor; box-shadow: 0 0 20px currentColor; animation: pulse-ring 2s infinite;"></div>
            <div>
                <h2 style="font-size: 1.4rem; font-weight: 800; text-transform: uppercase; margin-bottom: 0.2rem;">
                    @if($unresolvedIncidents > 0) Threats Detected @else Perimeter Secure @endif
                </h2>
                <p style="font-size: 0.9rem; opacity: 0.8; font-weight: 500;">
                    Monitoring {{ count($incidents) }} Firestore documents in 'reports' collection
                </p>
            </div>
        </div>
        <div style="text-align: right; font-family: monospace; opacity: 0.7;">
            <div style="font-size: 0.7rem; text-transform: uppercase;">Cloud Link</div>
            <div style="font-weight: bold;">FIRESTORE_ACTIVE</div>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="stats-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2.5rem; margin-bottom: 4rem;">
        <div class="card stat-card-premium" style="--accent-color: 99, 102, 241;">
            <div class="glow-bg"></div>
            <div class="stat-icon-wrapper"><div class="stat-icon-inner"><i data-lucide="map"></i></div></div>
            <div class="stat-content">
                <h3 class="stat-label">Infrastructure</h3>
                <div class="stat-value-container"><span class="value">{{ $totalLocations }}</span></div>
            </div>
        </div>

        <div class="card stat-card-premium" style="--accent-color: 168, 85, 247;">
            <div class="glow-bg"></div>
            <div class="stat-icon-wrapper"><div class="stat-icon-inner"><i data-lucide="alert-circle"></i></div></div>
            <div class="stat-content">
                <h3 class="stat-label">Reports Today</h3>
                <div class="stat-value-container"><span class="value">{{ $totalReportsToday }}</span></div>
            </div>
        </div>

        <div class="card stat-card-premium" style="--accent-color: 236, 72, 153;">
            <div class="glow-bg"></div>
            <div class="stat-icon-wrapper"><div class="stat-icon-inner"><i data-lucide="shield-alert"></i></div></div>
            <div class="stat-content">
                <h3 class="stat-label">Unresolved</h3>
                <div class="stat-value-container"><span class="value">{{ $unresolvedIncidents }}</span></div>
            </div>
        </div>
    </div>

    {{-- Firestore Incident Reports Table --}}
    <div class="card" style="background: white; border-radius: 2.5rem; padding: 0; overflow: hidden; border: 1px solid rgba(0,0,0,0.05); animation: fadeInUp 0.8s ease-out both;">
        <div style="padding: 2.5rem 3rem; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Live Incident Logs</h2>
            <div class="live-status-tag"><div class="pulse-dot"></div> Collection: reports</div>
        </div>
        
        <div style="padding: 1.5rem 2rem 2.5rem;">
            <table style="width: 100%; border-collapse: separate; border-spacing: 0 0.75rem;">
                <thead>
                    <tr style="color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; text-align: left;">
                        <th style="padding: 1rem;">Reporter</th>
                        <th style="padding: 1rem;">Incident Details</th>
                        <th style="padding: 1rem;">Time / Date</th>
                        <th style="padding: 1rem;">Address / Location</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incidents as $id => $incident)
                    <tr style="background: #f8fafc; transition: transform 0.2s ease;">
                        <td style="padding: 1.5rem 1rem; border-radius: 1rem 0 0 1rem;">
                            <div style="font-weight: 700;">{{ $incident['reporter'] }}</div>
                            <div style="font-size: 0.7rem; color: #94a3b8;">UID: {{ substr($id, 0, 8) }}</div>
                        </td>
                        <td style="padding: 1.5rem 1rem;">
                            <span style="display: inline-block; padding: 0.2rem 0.6rem; border-radius: 0.5rem; background: #fee2e2; color: #dc2626; font-size: 0.7rem; font-weight: 800; margin-bottom: 0.25rem;">
                                {{ strtoupper($incident['category']) }}
                            </span>
                            <div style="font-size: 0.85rem; color: #475569;">{{ $incident['incident_details'] }}</div>
                        </td>
                        <td style="padding: 1.5rem 1rem; color: #64748b; font-size: 0.85rem;">{{ $incident['timestamp'] }}</td>
                        <td style="padding: 1.5rem 1rem; border-radius: 0 1rem 1rem 0; display: flex; justify-content: space-between; align-items: center;">
                            <div style="display: flex; flex-direction: column; gap: 0.3rem;">
                                <div style="font-size: 0.8rem; color: #4f46e5; line-height: 1.4; max-width: 200px;">
                                    {{ $incident['location_string'] }}
                                </div>
                                @if($incident['latitude'] && $incident['longitude'])
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $incident['latitude'] }},{{ $incident['longitude'] }}" target="_blank" style="text-decoration: none; color: #6366f1; font-weight: 700; font-size: 0.85rem; display: flex; align-items: center; gap: 0.4rem;">
                                        <i data-lucide="map-pin" style="width: 14px; height: 14px;"></i> View Map
                                    </a>
                                @endif
                            </div>
                            
                            @if($incident['status'] === 'unresolved')
                                <form action="{{ route('admin.resolve', $id) }}" method="POST" style="margin-left: 1rem;">
                                    @csrf
                                    <button type="submit" class="action-btn-secondary" style="color: #10b981; border: 1px solid #10b981; padding: 0.4rem 0.8rem; border-radius: 0.5rem; cursor: pointer; font-weight: 600; background: transparent;">
                                        Resolve
                                    </button>
                                </form>
                            @else
                                <span style="color: #10b981; font-weight: 800; font-size: 0.75rem; margin-left: 1rem;">✓ SECURE</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align: center; padding: 4rem; color: #94a3b8;">No records found in Firestore.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
@keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
@keyframes pulse-ring { 0% { transform: scale(0.8); opacity: 0.5; } 50% { transform: scale(1.2); opacity: 0.3; } 100% { transform: scale(0.8); opacity: 0.5; } }
.stat-card-premium { position: relative; padding: 2.25rem !important; border-radius: 2.25rem !important; display: flex !important; align-items: center !important; gap: 1.75rem !important; background: rgba(255, 255, 255, 0.6) !important; border: 1px solid rgba(255, 255, 255, 0.4) !important; animation: fadeInUp 0.8s ease-out both; }
.value { font-size: 2.75rem !important; font-weight: 800 !important; color: #1e293b; }
.live-status-tag { background: rgba(16, 185, 129, 0.08); color: #059669; padding: 0.6rem 1.25rem; border-radius: 2rem; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; gap: 0.75rem; border: 1px solid rgba(16, 185, 129, 0.1); }
.pulse-dot { width: 8px; height: 8px; background: #10b981; border-radius: 50%; animation: pulse-ring 2s infinite; }
.action-btn-secondary:hover { background: #10b981 !important; color: white !important; }
</style>
@endsection