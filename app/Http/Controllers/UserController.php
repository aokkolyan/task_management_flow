<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', [
            'users' => User::with('department')->orderBy('name')->get(),
            'departments' => Department::withCount('users')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|min:3|max:60',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => ['required', Rule::in(User::ROLES)],
            'department_id' => 'nullable|exists:departments,id',
        ]);
        $u = User::create($d + ['is_active' => true]);
        AuditLog::record("Created user {$u->email} ({$u->role})");

        return back()->with('ok', 'User created.');
    }

    public function update(Request $r, User $user)
    {
        $d = $r->validate([
            'name' => 'required|string|min:3|max:60',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:8',
            'role' => ['required', Rule::in(User::ROLES)],
            'department_id' => 'nullable|exists:departments,id',
            'is_active' => 'nullable|boolean',
        ]);
        $d['is_active'] = $r->boolean('is_active');

        if ($user->id === $r->user()->id && ($d['role'] !== $user->role || ! $d['is_active'])) {
            return back()->withErrors(['role' => 'You cannot change your own role or deactivate yourself.']);
        }
        if (empty($d['password'])) {
            unset($d['password']);
        }
        if ($d['role'] !== $user->role) {
            AuditLog::record("Changed role of {$user->email}: {$user->role} -> {$d['role']}");
        }
        $user->update($d);
        AuditLog::record("Edited user {$user->email}");

        return back()->with('ok', 'User updated.');
    }

    public function destroy(Request $r, User $user)
    {
        if ($user->id === $r->user()->id) {
            return back()->withErrors(['role' => 'You cannot delete your own account.']);
        }
        AuditLog::record("Deleted user {$user->email}"); // their tasks become unassigned
        $user->delete();

        return back()->with('ok', 'User deleted.');
    }

    /** Used by the "+ New person" button on the task form (Manager or Admin). */
    public function quickStore(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|min:3|max:60',
            'email' => 'required|email|unique:users,email',
            'department_id' => 'nullable|exists:departments,id',
        ]);
        $password = Str::password(10, symbols: false);
        $u = User::create($d + ['password' => $password, 'role' => 'employee', 'is_active' => true])->load('department');
        AuditLog::record("Added employee {$u->email}");

        return response()->json([
            'id' => $u->id,
            'label' => $u->name . ' (' . ($u->department->name ?? '-') . ')',
            'password' => $password,
        ]);
    }
}
