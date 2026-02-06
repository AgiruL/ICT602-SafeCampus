@extends('layouts.admin')

@section('title', 'Add New Location')

@section('content')
<div style="max-width: 650px; margin: 0 auto;">
    <div class="section-header" style="margin-bottom: 2.5rem; display: flex; align-items: center; justify-content: space-between;">
        <h2 class="section-title" style="font-size: 1.5rem; font-weight: 700; color: var(--text);">Add New Location</h2>
        <a href="{{ route('admin.locations.index') }}" style="color: var(--text-muted); text-decoration: none; display: flex; align-items: center; gap: 0.5rem; font-size: 0.9rem; font-weight: 600; transition: all 0.3s ease; padding: 0.5rem 1rem; border-radius: 0.75rem; background: var(--glass-bg); border: 1px solid var(--glass-border);" onmouseover="this.style.color='var(--primary)'; this.style.transform='translateX(-4px)';" onmouseout="this.style.color='var(--text-muted)'; this.style.transform='translateX(0)';">
            <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i>
            Back to List
        </a>
    </div>

    <div class="card" style="padding: 3.5rem; background: var(--glass-bg); backdrop-filter: blur(24px); border: 1px solid var(--glass-border); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08); border-radius: 2rem;">
        <div style="text-align: center; margin-bottom: 3rem;">
            <div style="width: 80px; height: 80px; background: var(--accent-gradient); border-radius: 24px; display: flex; align-items: center; justify-content: center; color: white; margin: 0 auto 1.5rem; box-shadow: 0 20px 40px -10px rgba(99, 102, 241, 0.4); transform: rotate(-5deg); transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);" onmouseover="this.style.transform='rotate(0deg) scale(1.1)';" onmouseout="this.style.transform='rotate(-5deg) scale(1)';">
                <i data-lucide="map-pin" style="width: 40px; height: 40px;"></i>
            </div>
            <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text); margin-bottom: 0.5rem;">Create New Point</h3>
            <p style="color: var(--text-muted); font-size: 1rem; max-width: 300px; margin: 0 auto;">Register a new campus facility or security point for the system.</p>
        </div>

        <form action="{{ route('admin.locations.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 1.75rem;">
            @csrf
            
            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 0.6rem; color: var(--text); font-weight: 600; font-size: 0.95rem; margin-bottom: 0.8rem;">
                    <i data-lucide="type" style="width: 18px; height: 18px; color: var(--primary);"></i>
                    Location Name
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Safety Post Alpha" 
                       style="width: 100%; padding: 1.1rem 1.4rem; border-radius: 1.25rem; border: 1px solid var(--border); background: rgba(255, 255, 255, 0.5); font-size: 1rem; transition: all 0.3s ease; outline: none;"
                       onfocus="this.style.borderColor='var(--primary)'; this.style.background='white'; this.style.boxShadow='0 0 0 4px rgba(99, 102, 241, 0.1)';"
                       onblur="this.style.borderColor='var(--border)'; this.style.background='rgba(255, 255, 255, 0.5)'; this.style.boxShadow='none';">
            </div>

            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 0.6rem; color: var(--text); font-weight: 600; font-size: 0.95rem; margin-bottom: 0.8rem;">
                    <i data-lucide="layers" style="width: 18px; height: 18px; color: var(--primary);"></i>
                    Category Type
                </label>
                <div style="position: relative;">
                    <select name="type" required 
                            style="width: 100%; padding: 1.1rem 1.4rem; border-radius: 1.25rem; border: 1px solid var(--border); background: rgba(255, 255, 255, 0.5); font-size: 1rem; transition: all 0.3s ease; appearance: none; outline: none; cursor: pointer;"
                            onfocus="this.style.borderColor='var(--primary)'; this.style.background='white'; this.style.boxShadow='0 0 0 4px rgba(99, 102, 241, 0.1)';"
                            onblur="this.style.borderColor='var(--border)'; this.style.background='rgba(255, 255, 255, 0.5)'; this.style.boxShadow='none';">
                        <option value="security">Security Post</option>
                        <option value="clinic">Clinic</option>
                        <option value="emergency">Emergency Point</option>
                    </select>
                    <i data-lucide="chevron-down" style="position: absolute; right: 1.4rem; top: 50%; transform: translateY(-50%); width: 20px; height: 20px; color: var(--text-muted); pointer-events: none;"></i>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.6rem; color: var(--text); font-weight: 600; font-size: 0.95rem; margin-bottom: 0.8rem;">
                        <i data-lucide="navigation-2" style="width: 18px; height: 18px; color: var(--primary);"></i>
                        Latitude
                    </label>
                    <input type="number" step="any" name="latitude" value="{{ old('latitude') }}" required placeholder="1.2345" 
                           style="width: 100%; padding: 1.1rem 1.4rem; border-radius: 1.25rem; border: 1px solid var(--border); background: rgba(255, 255, 255, 0.5); font-size: 1rem; transition: all 0.3s ease; outline: none;"
                           onfocus="this.style.borderColor='var(--primary)'; this.style.background='white'; this.style.boxShadow='0 0 0 4px rgba(99, 102, 241, 0.1)';"
                           onblur="this.style.borderColor='var(--border)'; this.style.background='rgba(255, 255, 255, 0.5)'; this.style.boxShadow='none';">
                </div>
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.6rem; color: var(--text); font-weight: 600; font-size: 0.95rem; margin-bottom: 0.8rem;">
                        <i data-lucide="navigation-2" style="width: 18px; height: 18px; color: var(--primary); transform: rotate(90deg);"></i>
                        Longitude
                    </label>
                    <input type="number" step="any" name="longitude" value="{{ old('longitude') }}" required placeholder="103.1234" 
                           style="width: 100%; padding: 1.1rem 1.4rem; border-radius: 1.25rem; border: 1px solid var(--border); background: rgba(255, 255, 255, 0.5); font-size: 1rem; transition: all 0.3s ease; outline: none;"
                           onfocus="this.style.borderColor='var(--primary)'; this.style.background='white'; this.style.boxShadow='0 0 0 4px rgba(99, 102, 241, 0.1)';"
                           onblur="this.style.borderColor='var(--border)'; this.style.background='rgba(255, 255, 255, 0.5)'; this.style.boxShadow='none';">
                </div>
            </div>

            <div style="display: flex; gap: 1.25rem; margin-top: 1rem;">
                <button type="submit" style="flex: 2; background: var(--accent-gradient); color: white; padding: 1.25rem; border-radius: 1.5rem; font-weight: 700; font-size: 1.05rem; border: none; cursor: pointer; box-shadow: 0 15px 30px -10px rgba(99, 102, 241, 0.5); transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); display: flex; align-items: center; justify-content: center; gap: 0.75rem;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 20px 40px -10px rgba(99, 102, 241, 0.6)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 15px 30px -10px rgba(99, 102, 241, 0.5)';">
                    <i data-lucide="plus-circle" style="width: 20px; height: 20px;"></i>
                    Create Location
                </button>
                <a href="{{ route('admin.locations.index') }}" style="flex: 1; padding: 1.25rem; border-radius: 1.5rem; font-weight: 600; font-size: 1rem; border: 1px solid var(--border); text-decoration: none; color: var(--text-muted); transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; background: white;" onmouseover="this.style.background='var(--bg)'; this.style.color='var(--text)'; this.style.borderColor='var(--text-muted)';" onmouseout="this.style.background='white'; this.style.color='var(--text-muted)'; this.style.borderColor='var(--border)';">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
