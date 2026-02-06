@extends('layouts.admin')

@section('title', 'Locations')

@section('content')
<div class="section-header" style="margin-bottom: 3rem; display: flex; align-items: flex-end; justify-content: space-between;">
    <div>
        <p style="color: var(--primary); font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.15em; margin-bottom: 0.5rem;">Infrastructure Management</p>
        <h2 style="font-size: 1.75rem; font-weight: 800; color: var(--text); letter-spacing: -0.02em;">Campus Facilities</h2>
    </div>
    <a href="{{ route('admin.locations.create') }}" 
       style="background: var(--accent-gradient); color: white; padding: 1rem 2rem; border-radius: 1.25rem; text-decoration: none; display: flex; align-items: center; gap: 0.75rem; font-weight: 700; font-size: 0.95rem; box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.4); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
        <i data-lucide="plus-circle" style="width: 20px; height: 20px;"></i>
        Add New Location
    </a>
</div>

<div class="card" style="padding: 0; overflow: hidden; border-radius: 2.5rem; background: var(--glass-bg); backdrop-filter: blur(24px); border: 1px solid var(--glass-border); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);">
    <table class="locations-table" style="width: 100%; border-collapse: separate; border-spacing: 0;">
        <thead>
            <tr style="color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; text-align: left;">
                <th style="padding: 1.5rem 2rem; border-bottom: 1px solid var(--border); width: 80px;">ID</th>
                <th style="padding: 1.5rem 2rem; border-bottom: 1px solid var(--border);">Facility Name</th>
                <th style="padding: 1.5rem 2rem; border-bottom: 1px solid var(--border);">Type</th>
                <th style="padding: 1.5rem 2rem; border-bottom: 1px solid var(--border);">Location</th>
                <th style="padding: 1.5rem 2rem; border-bottom: 1px solid var(--border); text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($locations as $location)
            <tr class="animate-row" style="transition: all 0.4s ease;">
                <td style="padding: 1.75rem 2rem; border-bottom: 1px solid var(--border); color: var(--text-muted); font-weight: 700;">
                    #{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                </td>
                <td style="padding: 1.75rem 2rem; border-bottom: 1px solid var(--border);">
                    <div style="display: flex; align-items: center; gap: 1.25rem;">
                        <div class="location-avatar" style="width: 48px; height: 48px; background: #f1f5f9; border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                            <i data-lucide="{{ $location->type == 'security' ? 'shield' : ($location->type == 'clinic' ? 'activity' : 'alert-octagon') }}" style="width: 22px; height: 22px;"></i>
                        </div>
                        <div style="font-weight: 700; color: var(--text);">{{ $location->name }}</div>
                    </div>
                </td>
                <td style="padding: 1.75rem 2rem; border-bottom: 1px solid var(--border);">
                    <span class="badge-modern badge-{{ strtolower($location->type) }}" style="padding: 0.6rem 1.2rem; border-radius: 12px; font-size: 0.7rem; font-weight: 800; text-transform: uppercase;">
                        {{ $location->type }}
                    </span>
                </td>
                <td style="padding: 1.75rem 2rem; border-bottom: 1px solid var(--border);">
                    <div style="display: flex; flex-direction: column; gap: 0.3rem;">
                        <div style="font-size: 0.8rem; color: #64748b; font-family: monospace;">
                            {{ number_format($location->latitude, 5) }}, {{ number_format($location->longitude, 5) }}
                        </div>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $location->latitude }},{{ $location->longitude }}" target="_blank" style="text-decoration: none; color: #6366f1; font-weight: 700; font-size: 0.85rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i data-lucide="map-pin" style="width: 14px; height: 14px;"></i> View Map
                        </a>
                    </div>
                </td>
                <td style="padding: 1.75rem 2rem; border-bottom: 1px solid var(--border); text-align: right;">
                    <div style="display: flex; gap: 0.8rem; justify-content: flex-end;">
                        <a href="{{ route('admin.locations.edit', $location) }}" class="action-btn edit-btn" style="color: var(--primary); border: 1px solid var(--border); padding: 0.5rem; border-radius: 10px; display: inline-flex;">
                            <i data-lucide="edit-3" style="width: 18px; height: 18px;"></i>
                        </a>
                        <form action="{{ route('admin.locations.destroy', $location) }}" method="POST" onsubmit="return confirm('Remove facility?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-btn delete-btn" style="color: #ef4444; border: 1px solid var(--border); padding: 0.5rem; border-radius: 10px; background: transparent; cursor: pointer;">
                                <i data-lucide="trash-2" style="width: 18px; height: 18px;"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="padding: 4rem; text-align: center;">No campus infrastructure registered.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection