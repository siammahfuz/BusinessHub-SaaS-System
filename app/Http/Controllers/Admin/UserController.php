<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Support\AccessControl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->whereNull('tenant_id')
            ->with('roles')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            })
            ->when($request->filled('role'), fn ($q) => $q->whereHas('roles', fn ($r) => $r->where('slug', $request->string('role'))))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => Role::whereNull('tenant_id')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.users.form', [
            'user' => null,
            'roles' => Role::whereNull('tenant_id')->orderBy('name')->get(),
            'assignable' => AccessControl::platformRoles(),
        ]);
    }

    public function store(Request $request, ActivityLogger $logger)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'string', Rule::in(array_keys(AccessControl::platformRoles()))],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'status' => 'active',
            'is_platform_admin' => $data['role'] === 'super_admin',
            'email_verified_at' => now(),
        ]);

        $role = Role::whereNull('tenant_id')->where('slug', $data['role'])->firstOrFail();
        $user->roles()->attach($role);

        $logger->log('platform.user.created', "Platform user {$user->name} created", $user);

        return redirect()->route('admin.users.index')->with('success', 'Platform user created.');
    }

    public function edit(User $user)
    {
        abort_if($user->tenant_id !== null, 404);

        return view('admin.users.form', [
            'user' => $user->load('roles'),
            'roles' => Role::whereNull('tenant_id')->orderBy('name')->get(),
            'assignable' => AccessControl::platformRoles(),
        ]);
    }

    public function update(Request $request, User $user, ActivityLogger $logger)
    {
        abort_if($user->tenant_id !== null, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'string', Rule::in(array_keys(AccessControl::platformRoles()))],
        ]);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'is_platform_admin' => $data['role'] === 'super_admin',
        ]);

        if (! empty($data['password'])) {
            $user->update(['password' => Hash::make($data['password'])]);
        }

        $role = Role::whereNull('tenant_id')->where('slug', $data['role'])->firstOrFail();
        abort_if($user->id === auth()->id() && $data['role'] !== 'super_admin' && $user->isSuperAdmin(), 422, 'You cannot remove your own super administrator role.');
        $user->roles()->sync([$role->id]);

        $logger->log('platform.user.updated', "Platform user {$user->name} updated", $user);

        return redirect()->route('admin.users.index')->with('success', 'Platform user updated.');
    }

    public function status(Request $request, User $user, ActivityLogger $logger)
    {
        abort_if($user->tenant_id !== null, 404);
        abort_if($user->id === auth()->id(), 422, 'You cannot change your own account status.');

        $user->update(['status' => $user->status === 'active' ? 'inactive' : 'active']);
        $logger->log('platform.user.status', "Platform user {$user->name} set to {$user->status}", $user);

        return back()->with('success', 'User status updated.');
    }
}
