<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct()
    {
        // Allow only super admins to manage users, but let normal admins view the list
        $this->middleware('super')->except(['listForAdmin']);
    }

    /**
     * Display a listing of the resource (super admins only).
     */
    public function index()
    {
        $users = User::oldest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Read-only listing for normal admins.
     */
    public function listForAdmin()
    {
        $users = User::oldest()->paginate(10);
        return view('admin.users.view', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:admin,user',
        ]);

        $new = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'approved' => $request->boolean('approved', true),
        ]);

        // Audit log - Passing array (Laravel handles JSON conversion)
        AuditLog::create([
            'actor_id' => auth()->id(),
            'action' => 'create_user',
            'target_id' => $new->id,
            'metadata' => ['role' => $new->role, 'email' => $new->email],
            'message' => 'Created user: ' . $new->name,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|string|in:admin,user',
        ]);

        // Security check
        if ($user->is_super && !auth()->user()->is_super) {
            return redirect()->route('admin.users.index')->with('error', 'You cannot modify a super admin.');
        }

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'approved' => $request->boolean('approved', $user->approved),
        ];

        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $before = $user->getOriginal();
        $user->update($userData);

        AuditLog::create([
            'actor_id' => auth()->id(),
            'action' => 'update_user',
            'target_id' => $user->id,
            'metadata' => ['changes' => $user->getChanges()],
            'message' => 'Updated user profile for ' . $user->name,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function approve(User $user)
    {
        if ($user->role !== 'admin') {
            return redirect()->route('admin.users.index')->with('error', 'Only admin applicants can be approved.');
        }

        $user->update(['approved' => true]);

        AuditLog::create([
            'actor_id' => auth()->id(),
            'action' => 'approve_user',
            'target_id' => $user->id,
            'metadata' => ['approved' => true],
            'message' => 'Approved admin account: ' . $user->email,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User approved successfully.');
    }

    public function destroy(User $user)
    {
        // 1. Prevent self-deletion
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')->with('error', 'You cannot delete yourself.');
        }

        // 2. Prevent deleting a super admin
        if ($user->is_super) {
            return redirect()->route('admin.users.index')->with('error', 'You cannot delete a super admin.');
        }

        // 3. Create Audit log BEFORE deleting (Solves Foreign Key Error)
        AuditLog::create([
            'actor_id' => auth()->id(),
            'action' => 'delete_user',
            'target_id' => $user->id,
            'metadata' => ['deleted_user_email' => $user->email, 'deleted_user_name' => $user->name],
            'message' => 'Deleted user account: ' . $user->name,
        ]);

        // 4. Execute deletion
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}