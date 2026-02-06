@extends('layouts.admin')

@section('title', 'Users')

@section('content')
<div class="section-header" style="margin-bottom: 3rem; display: flex; align-items: flex-end; justify-content: space-between;">
    <div>
        <p style="color: var(--primary); font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.15em; margin-bottom: 0.5rem;">Access Control</p>
        <h2 style="font-size: 1.75rem; font-weight: 800; color: var(--text); letter-spacing: -0.02em;">User Management</h2>
    </div>
    <a href="{{ route('admin.users.create') }}" 
       style="background: var(--accent-gradient); color: white; padding: 1rem 2rem; border-radius: 1.25rem; text-decoration: none; display: flex; align-items: center; gap: 0.75rem; font-weight: 700; font-size: 0.95rem; box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.4); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);"
       onmouseover="this.style.transform='translateY(-5px) scale(1.02)'; this.style.boxShadow='0 15px 30px -5px rgba(99, 102, 241, 0.5)';"
       onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 10px 25px -5px rgba(99, 102, 241, 0.4)';"
    >
        <i data-lucide="user-plus" style="width: 20px; height: 20px;"></i>
        Register New User
    </a>
</div>

<style>
    .users-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .users-table th {
        text-align: left;
        padding: 1.5rem 2rem;
        color: var(--text-muted);
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        border-bottom: 1px solid var(--border);
        background: rgba(255, 255, 255, 0.3);
    }
    .users-table td {
        padding: 1.75rem 2rem;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
        transition: all 0.4s ease;
        background: rgba(255, 255, 255, 0.4);
    }
    .users-table tr:last-child td {
        border-bottom: none;
    }
    .users-table tr {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .users-table tr:not(.empty-row):hover td {
        background: rgba(255, 255, 255, 0.8);
    }
    .users-table tr:not(.empty-row):hover {
        transform: scale(1.002) translateY(-2px);
        z-index: 10;
        position: relative;
        box-shadow: 0 15px 40px -15px rgba(0, 0, 0, 0.08);
    }

    .user-avatar-premium {
        width: 48px;
        height: 48px;
        background: var(--accent-gradient);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 800;
        font-size: 1.1rem;
        box-shadow: 0 8px 20px -5px rgba(99, 102, 241, 0.4);
        border: 2px solid white;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .action-btn {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid var(--border);
        color: var(--text-muted);
        text-decoration: none;
        background: white;
        cursor: pointer;
    }
    .action-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px -5px rgba(0, 0, 0, 0.1);
    }
    .edit-btn:hover { color: var(--primary); border-color: var(--primary); }
    .delete-btn:hover:not(:disabled) { color: #ef4444; border-color: #ef4444; background: rgba(239, 68, 68, 0.02); }

    .badge-status {
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .badge-admin { background: rgba(99, 102, 241, 0.08); color: var(--primary); }
    .badge-you { background: rgba(16, 185, 129, 0.08); color: #059669; }

    @keyframes fadeInSlide {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-row {
        animation: fadeInSlide 0.6s ease-out forwards;
    }

    .pagination-container {
        padding: 2rem;
        background: rgba(255, 255, 255, 0.2);
        border-top: 1px solid var(--border);
        display: flex;
        justify-content: center;
    }
</style>

<div class="card" style="padding: 0; overflow: hidden; border-radius: 2.5rem; background: var(--glass-bg); backdrop-filter: blur(24px); border: 1px solid var(--glass-border); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);">
    <table class="users-table">
        <thead>
            <tr>
                <th style="padding-left: 2rem; width: 80px;">ID</th>
                <th>User Information</th>
                <th>Email Address</th>
                <th>Access Date</th>
                <th style="text-align: right; padding-right: 2.5rem;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr class="animate-row" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                <td style="padding-left: 2rem; color: var(--text-muted); font-weight: 700; font-size: 0.85rem;">
                    #{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 1.25rem;">
                        <div class="user-avatar-premium">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div>
                            <div style="font-weight: 700; color: var(--text); font-size: 1rem; letter-spacing: -0.01em;">{{ $user->name }}</div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.25rem;">
                                @if(auth()->id() === $user->id)
                                    <span class="badge-status badge-you">
                                        <i data-lucide="user" style="width: 12px; height: 12px;"></i>
                                        Current User
                                    </span>
                                @endif
                                <span class="badge-status {{ $user->role === 'admin' ? 'badge-admin' : 'badge-status' }}" style="{{ $user->role === 'user' ? 'background: rgba(100, 116, 139, 0.08); color: #64748b;' : '' }}">
                                    <i data-lucide="{{ $user->role === 'admin' ? 'shield' : 'user' }}" style="width: 12px; height: 12px;"></i>
                                    {{ ucfirst($user->role) }}
                                </span>

                                @if($user->role === 'admin' && !$user->approved)
                                    <span class="badge-status" style="background: rgba(250, 204, 21, 0.08); color: #b45309; font-weight: 700;">Pending Approval</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 0.6rem; color: var(--text); font-weight: 500;">
                        <div style="width: 32px; height: 32px; background: #f8fafc; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); border: 1px solid var(--border);">
                            <i data-lucide="mail" style="width: 14px; height: 14px;"></i>
                        </div>
                        {{ $user->email }}
                    </div>
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 0.6rem; color: var(--text-muted); font-size: 0.9rem; font-weight: 500;">
                        <i data-lucide="calendar" style="width: 16px; height: 16px;"></i>
                        {{ $user->created_at->format('M d, Y') }}
                    </div>
                </td>
                <td style="padding-right: 2.5rem;">
                    <div style="display: flex; gap: 0.8rem; justify-content: flex-end;">
                        @if(auth()->user()->is_super)
                        <a href="{{ route('admin.users.edit', $user) }}" class="action-btn edit-btn" title="Edit User">
                            <i data-lucide="edit-3" style="width: 18px; height: 18px;"></i>
                        </a>

                        @if($user->role === 'admin' && !$user->approved)
                        <form action="{{ route('admin.users.approve', $user) }}" method="POST" onsubmit="return confirm('Approve this admin?')">
                            @csrf
                            <button type="submit" class="action-btn" title="Approve Admin">
                                <i data-lucide="check" style="width: 18px; height: 18px;"></i>
                            </button>
                        </form>
                        @endif

                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn delete-btn" title="Delete User" {{ auth()->id() === $user->id ? 'disabled style=opacity:0.4;cursor:not-allowed' : '' }}>
                                <i data-lucide="trash-2" style="width: 18px; height: 18px;"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr class="empty-row">
                <td colspan="5" style="padding: 6rem 2rem; text-align: center;">
                    <div style="text-align: center;">
                        <div style="width: 80px; height: 80px; background: white; border-radius: 24px; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem; color: var(--text-muted); box-shadow: 0 15px 35px -10px rgba(0, 0, 0, 0.08);">
                            <i data-lucide="users" style="width: 40px; height: 40px; color: var(--primary); opacity: 0.8;"></i>
                        </div>
                        <h3 style="font-size: 1.5rem; font-weight: 800; color: var(--text); margin-bottom: 0.75rem;">No Users Found</h3>
                        <p style="color: var(--text-muted); font-weight: 500; font-size: 1.05rem; max-width: 400px; margin: 0 auto; line-height: 1.6;">It seems there are no users registered in the system yet.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($users->hasPages())
    <div class="pagination-container">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
