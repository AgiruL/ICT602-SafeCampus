@extends('layouts.admin')

@section('title', 'All Users (Read Only)')

@section('content')
<style>
    .eyebrow { color:var(--primary); font-weight:700; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.12em; margin-bottom:0.25rem; }
    .page-title { font-size:1.75rem; font-weight:800; color:var(--text); letter-spacing:-0.02em; }
    .title-badge { font-size:0.82rem; padding:6px 10px; border-radius:999px; background:linear-gradient(90deg,#f3e8ff,#eef2ff); color:#7c3aed; font-weight:700; box-shadow:0 6px 18px rgba(124,58,237,0.08); }
    .muted-note { color:var(--text-muted); margin-top:0.5rem; font-weight:500; }
    .users-table { width:100%; border-collapse: separate; border-spacing:0; }
    .users-table thead th { padding:1.25rem 1.5rem; text-align:left; color:var(--text-muted); font-size:0.85rem; font-weight:700; }
    .users-table tbody td { padding:1.25rem 1.5rem; vertical-align:middle; }
    .users-table tbody tr { background: white; }
    .animate-row { transition: transform 0.18s ease, box-shadow 0.18s ease; }
    .animate-row:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(17,24,39,0.06); }
    .user-avatar-premium { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-weight:700; color:white; background:linear-gradient(135deg,#6366f1,#a855f7); box-shadow:0 6px 20px rgba(99,102,241,0.12); }
    .badge-status { padding:6px 8px; border-radius:10px; background:rgba(99,102,241,0.06); color:var(--primary); font-weight:700; font-size:0.78rem; display:inline-flex; align-items:center; gap:6px; }
    .badge-you { background: rgba(255,255,255,0.06); color:var(--text); border:1px solid rgba(255,255,255,0.02); }
    .badge-admin { background: rgba(168,85,247,0.08); color:#6d28d9; }
    .pagination-container { padding:1rem 1.25rem; display:flex; justify-content:flex-end; border-top:1px solid rgba(226,232,240,0.6); background:transparent; }
</style>
<div class="section-header" style="margin-bottom: 3rem;">
    <div>
        <p class="eyebrow">Access Control</p>
        <div style="display:flex;align-items:center;gap:12px">
            <h2 class="page-title">User Directory</h2>
            <span class="title-badge">Read Only</span>
        </div>
        @if(auth()->check() && auth()->user()->role === 'admin' && !auth()->user()->is_super)
            <p class="muted-note">You have read-only access to the user directory — contact a super admin to make changes.</p>
        @endif
    </div>
</div>

<div class="card" style="padding: 0; overflow: hidden; border-radius: 2.5rem; background: var(--glass-bg); backdrop-filter: blur(24px); border: 1px solid var(--glass-border); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);">
    <table class="users-table">
        <thead>
            <tr>
                <th style="padding-left: 2rem; width: 80px;">ID</th>
                <th>User Information</th>
                <th>Email Address</th>
                <th>Access Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr class="animate-row" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                <td style="padding-left: 2rem; color: var(--text-muted); font-weight: 700; font-size: 0.85rem;">#{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                <td>
                    <div style="display: flex; align-items: center; gap: 1.25rem;">
                        <div class="user-avatar-premium">{{ substr($user->name, 0, 1) }}</div>
                        <div>
                            <div style="font-weight: 700; color: var(--text); font-size: 1rem; letter-spacing: -0.01em;">{{ $user->name }}</div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.25rem;">
                                @if(auth()->id() === $user->id)
                                    <span class="badge-status badge-you"> <i data-lucide="user" style="width: 12px; height: 12px;"></i> Current User </span>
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
                    <div style="display: flex; align-items: center; gap: 0.6rem; color: var(--text); font-weight: 500;"> <div style="width: 32px; height: 32px; background: #f8fafc; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--text-muted); border: 1px solid var(--border);"><i data-lucide="mail" style="width: 14px; height: 14px;"></i></div> {{ $user->email }} </div>
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 0.6rem; color: var(--text-muted); font-size: 0.9rem; font-weight: 500;"> <i data-lucide="calendar" style="width: 16px; height: 16px;"></i> {{ $user->created_at->format('M d, Y') }} </div>
                </td>
            </tr>
            @empty
            <tr class="empty-row">
                <td colspan="4" style="padding: 6rem 2rem; text-align: center;"> <div style="text-align: center;"><h3 style="font-size: 1.5rem; font-weight: 800; color: var(--text); margin-bottom: 0.75rem;">No Users Found</h3> <p style="color: var(--text-muted); font-weight: 500; font-size: 1.05rem; max-width: 400px; margin: 0 auto; line-height: 1.6;">No users are available.</p></div> </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($users->hasPages())<div class="pagination-container">{{ $users->links() }}</div>@endif
</div>
@endsection