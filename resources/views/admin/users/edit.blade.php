@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div style="max-width: 650px; margin: 0 auto;">
<div class="section-header" style="margin-bottom: 3rem; display: flex; align-items: flex-end; justify-content: space-between;">
    <div>
        <p style="color: var(--primary); font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.15em; margin-bottom: 0.5rem;">Member Profile</p>
        <h2 style="font-size: 1.75rem; font-weight: 800; color: var(--text); letter-spacing: -0.02em;">Edit User</h2>
    </div>
    <a href="{{ route('admin.users.index') }}" 
       style="background: white; color: var(--text); padding: 0.8rem 1.5rem; border: 1px solid var(--border); border-radius: 14px; display: flex; align-items: center; gap: 0.75rem; transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); text-decoration: none; font-weight: 700; font-size: 0.9rem; box-shadow: 0 4px 10px -2px rgba(0, 0, 0, 0.05);"
       onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 20px -5px rgba(0,0,0,0.1)'; this.style.borderColor='var(--text)';"
       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 10px -2px rgba(0, 0, 0, 0.05)'; this.style.borderColor='var(--border)';"
    >
        <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i>
        Back to List
    </a>
</div>

    @if($errors->any())
        <div class="error-card animate-fadeIn" style="margin-bottom: 2.5rem; border-left: 4px solid #ef4444; padding: 1.5rem 2rem; background: rgba(254, 242, 242, 0.6); backdrop-filter: blur(10px); border-radius: 1.25rem; border: 1px solid rgba(239, 68, 68, 0.1);">
            <div style="color: #dc2626; font-weight: 700; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.75rem;">
                <i data-lucide="alert-circle" style="width: 22px; height: 22px;"></i>
                Update Errors
            </div>
            <ul style="list-style: none; padding-left: 0;">
                @foreach($errors->all() as $error)
                    <li style="color: #b91c1c; font-size: 0.9rem; margin-bottom: 0.3rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span style="width: 4px; height: 4px; background: #dc2626; border-radius: 50%;"></span>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .form-animate { animation: fadeInUp 0.6s ease-out forwards; opacity: 0; }
        .input-premium {
            width: 100%; 
            padding: 1.1rem 1.4rem; 
            border-radius: 1.25rem; 
            border: 1px solid var(--border); 
            background: rgba(255, 255, 255, 0.5); 
            font-size: 1rem; 
            font-weight: 500;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
            outline: none;
            color: var(--text);
        }
        .input-premium:focus {
            border-color: var(--primary); 
            background: white; 
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1), 0 10px 20px -10px rgba(99, 102, 241, 0.2);
            transform: translateY(-2px);
        }
        .label-premium {
            display: flex; 
            align-items: center; 
            gap: 0.6rem; 
            color: var(--text); 
            font-weight: 700; 
            font-size: 0.9rem; 
            margin-bottom: 0.8rem;
            letter-spacing: -0.01em;
        }
    </style>

    <div class="card form-animate" style="padding: 4rem; background: var(--glass-bg); backdrop-filter: blur(24px); border: 1px solid var(--glass-border); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08); border-radius: 2.5rem; position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 6px; background: var(--accent-gradient);"></div>
        
        <div style="text-align: center; margin-bottom: 3.5rem;">
            <div style="width: 84px; height: 84px; background: var(--accent-gradient); border-radius: 24px; display: flex; align-items: center; justify-content: center; color: white; margin: 0 auto 1.5rem; box-shadow: 0 20px 40px -10px rgba(99, 102, 241, 0.4); transform: rotate(-5deg);">
                <i data-lucide="user-cog" style="width: 42px; height: 42px; stroke-width: 2.5px;"></i>
            </div>
            <h3 style="font-size: 1.5rem; font-weight: 800; color: var(--text); margin-bottom: 0.5rem; letter-spacing: -0.02em;">Update Profile Details</h3>
            <p style="color: var(--text-muted); font-size: 1rem; max-width: 350px; margin: 0 auto; line-height: 1.6;">Editing information for <strong>{{ $user->name }}</strong>. Keep password fields blank to retain the current password.</p>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" style="display: flex; flex-direction: column; gap: 2rem;">
            @csrf
            @method('PUT')
            
            <div class="form-group form-animate" style="animation-delay: 0.1s;">
                <label class="label-premium">
                    <i data-lucide="user" style="width: 18px; height: 18px; color: var(--primary);"></i>
                    Full Name
                </label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required placeholder="e.g. John Doe" class="input-premium">
            </div>

            <div class="form-group form-animate" style="animation-delay: 0.2s;">
                <label class="label-premium">
                    <i data-lucide="mail" style="width: 18px; height: 18px; color: var(--primary);"></i>
                    Email Address
                </label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required placeholder="name@university.edu" class="input-premium">
            </div>

            <div class="form-group form-animate" style="animation-delay: 0.25s;">
                <label class="label-premium">
                    <i data-lucide="shield" style="width: 18px; height: 18px; color: var(--primary);"></i>
                    Account Role
                </label>
                <select name="role" required class="input-premium" style="appearance: none; cursor: pointer;">
                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User (Standard Member)</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator (System Control)</option>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div class="form-group form-animate" style="animation-delay: 0.3s;">
                    <label class="label-premium">
                        <i data-lucide="lock" style="width: 18px; height: 18px; color: var(--primary);"></i>
                        New Password (Optional)
                    </label>
                    <input type="password" name="password" placeholder="••••••••" class="input-premium">
                </div>
                <div class="form-group form-animate" style="animation-delay: 0.4s;">
                    <label class="label-premium">
                        <i data-lucide="shield-check" style="width: 18px; height: 18px; color: var(--primary);"></i>
                        Confirm New Password
                    </label>
                    <input type="password" name="password_confirmation" placeholder="••••••••" class="input-premium">
                </div>
            </div>

            <div style="display: flex; gap: 1.5rem; margin-top: 1.5rem;" class="form-animate" style="animation-delay: 0.5s;">
                <button type="submit" 
                        style="flex: 2; background: var(--accent-gradient); color: white; padding: 1.25rem; border-radius: 1.5rem; font-weight: 800; font-size: 1.05rem; border: none; cursor: pointer; box-shadow: 0 15px 30px -10px rgba(99, 102, 241, 0.4); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); display: flex; align-items: center; gap: 0.75rem; justify-content: center;"
                        onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 20px 40px -10px rgba(99, 102, 241, 0.6)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 15px 30px -10px rgba(99, 102, 241, 0.4)';"
                >
                    <i data-lucide="save" style="width: 20px; height: 20px;"></i>
                    Sync Changes
                </button>
                <a href="{{ route('admin.users.index') }}" 
                   style="flex: 1; padding: 1.25rem; border-radius: 1.5rem; font-weight: 700; font-size: 1rem; border: 1px solid var(--border); text-decoration: none; color: var(--text-muted); transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; background: white;"
                   onmouseover="this.style.borderColor='var(--text)'; this.style.color='var(--text)';"
                   onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--text-muted)';"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
