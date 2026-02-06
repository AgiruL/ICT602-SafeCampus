@extends('layouts.admin')

@section('title', 'Edit Location')

@section('content')
<div style="max-width: 650px; margin: 0 auto;">
    <div class="section-header" style="margin-bottom: 2rem;">
        <h2 class="section-title">Edit Location</h2>
        <a href="{{ route('admin.locations.index') }}" style="color: var(--text-muted); text-decoration: none; display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; font-weight: 500; transition: color 0.2s;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--text-muted)'">
            <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i>
            Back to List
        </a>
    </div>

    <div class="card" style="padding: 3rem;">
        <div style="text-align: center; margin-bottom: 2.5rem;">
            <div style="width: 64px; height: 64px; background: var(--accent-gradient); border-radius: 20px; display: flex; align-items: center; justify-content: center; color: white; margin: 0 auto 1.25rem; box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4);">
                <i data-lucide="edit-3" style="width: 32px; height: 32px;"></i>
            </div>
            <p style="color: var(--text-muted); font-size: 0.95rem;">Update details for <span style="color: var(--text); font-weight: 600;">{{ $location->name }}</span></p>
        </div>

        <form action="{{ route('admin.locations.update', $location) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="group" style="margin-bottom: 2rem;">
                <label style="display: flex; align-items: center; gap: 0.6rem; color: var(--text); font-weight: 600; font-size: 0.9rem; margin-bottom: 0.75rem;">
                    <i data-lucide="type" style="width: 18px; height: 18px; color: var(--primary);"></i>
                    Location Name
                </label>
                <input type="text" name="name" value="{{ $location->name }}" required 
                       style="padding: 1rem 1.25rem; border-radius: 1rem; border: 1px solid var(--border); font-size: 1rem; transition: all 0.3s ease;">
            </div>

            <div class="group" style="margin-bottom: 2rem;">
                <label style="display: flex; align-items: center; gap: 0.6rem; color: var(--text); font-weight: 600; font-size: 0.9rem; margin-bottom: 0.75rem;">
                    <i data-lucide="layers" style="width: 18px; height: 18px; color: var(--primary);"></i>
                    Category Type
                </label>
                <div style="position: relative;">
                    <select name="type" required style="padding: 1rem 1.25rem; border-radius: 1rem; border: 1px solid var(--border); font-size: 1rem; appearance: none; background: white; cursor: pointer;">
                        <option value="security" {{ $location->type == 'security' ? 'selected' : '' }}>Security Post</option>
                        <option value="clinic" {{ $location->type == 'clinic' ? 'selected' : '' }}>Clinic</option>
                        <option value="emergency" {{ $location->type == 'emergency' ? 'selected' : '' }}>Emergency Point</option>
                    </select>
                    <i data-lucide="chevron-down" style="position: absolute; right: 1.25rem; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: var(--text-muted); pointer-events: none;"></i>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2.5rem;">
                <div class="group">
                    <label style="display: flex; align-items: center; gap: 0.6rem; color: var(--text); font-weight: 600; font-size: 0.9rem; margin-bottom: 0.75rem;">
                        <i data-lucide="navigation-2" style="width: 18px; height: 18px; color: var(--primary);"></i>
                        Latitude
                    </label>
                    <input type="number" step="any" name="latitude" value="{{ $location->latitude }}" required 
                           style="padding: 1rem 1.25rem; border-radius: 1rem; border: 1px solid var(--border); font-size: 1rem;">
                </div>
                <div class="group">
                    <label style="display: flex; align-items: center; gap: 0.6rem; color: var(--text); font-weight: 600; font-size: 0.9rem; margin-bottom: 0.75rem;">
                        <i data-lucide="navigation-2" style="width: 18px; height: 18px; color: var(--primary); transform: rotate(90deg);"></i>
                        Longitude
                    </label>
                    <input type="number" step="any" name="longitude" value="{{ $location->longitude }}" required 
                           style="padding: 1rem 1.25rem; border-radius: 1rem; border: 1px solid var(--border); font-size: 1rem;">
                </div>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn" style="flex: 1; background: var(--accent-gradient); color: white; padding: 1.1rem; border-radius: 1.25rem; font-weight: 700; font-size: 1rem; border: none; cursor: pointer; box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.4); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 15px 30px -5px rgba(99, 102, 241, 0.5)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 25px -5px rgba(99, 102, 241, 0.4)';">
                    Update Location
                </button>
                <a href="{{ route('admin.locations.index') }}" class="btn" style="padding: 1.1rem 2rem; border-radius: 1.25rem; font-weight: 600; border: 1px solid var(--border); text-decoration: none; color: var(--text-muted); transition: all 0.3s ease;" onmouseover="this.style.background='var(--bg)'; this.style.color='var(--text)';" onmouseout="this.style.background='transparent'; this.style.color='var(--text-muted)';">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
