<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\PlanLimitService;
use App\Support\AccessControl;
use App\Support\Tenancy\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::query()
            ->with('user')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(fn ($q) => $q->where('employee_no', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->boolean('status')))
            ->orderBy('employee_no')
            ->paginate(15)
            ->withQueryString();

        return view('tenant.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('tenant.employees.form', [
            'employee' => null,
            'roles' => $this->assignableRoles(),
        ]);
    }

    public function store(Request $request, PlanLimitService $limits, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();
        $limits->ensureCanAdd($tenant, 'employees');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['nullable', 'string', 'max:40'],
            'role' => ['required', 'string', Rule::in(array_keys($this->assignableRoles()))],
            'designation' => ['nullable', 'string', 'max:120'],
            'department' => ['nullable', 'string', 'max:120'],
            'joining_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($tenant, $data, $logger) {
            $roleDefinition = AccessControl::tenantRoles()[$data['role']] ?? null;

            $user = User::create([
                'tenant_id' => $tenant->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'status' => 'active',
                'created_by' => auth()->id(),
            ]);

            $role = Role::firstOrCreate(
                ['tenant_id' => $tenant->id, 'slug' => $data['role']],
                ['name' => $roleDefinition['name'] ?? str($data['role'])->headline()->toString(), 'is_system' => true]
            );
            if ($roleDefinition) {
                $role->permissions()->sync(Permission::whereIn('slug', $roleDefinition['permissions'])->pluck('id'));
            }
            $user->roles()->attach($role);

            Employee::create([
                'tenant_id' => $tenant->id,
                'user_id' => $user->id,
                'employee_no' => 'EMP-'.str_pad((string) ($tenant->employees()->withTrashed()->count() + 1), 4, '0', STR_PAD_LEFT),
                'designation' => $data['designation'] ?? $role->name,
                'department' => $data['department'] ?? null,
                'joining_date' => $data['joining_date'] ?? today(),
                'salary' => $data['salary'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'status' => true,
            ]);

            $logger->log('employee.created', "Employee {$user->name} added", $user);
        });

        return redirect()->route('tenant.employees.index')->with('success', 'Employee added successfully. They can now sign in with their email and password.');
    }

    public function edit(Employee $employee)
    {
        return view('tenant.employees.form', [
            'employee' => $employee->load('user'),
            'roles' => $this->assignableRoles(),
        ]);
    }

    public function update(Request $request, Employee $employee, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();
        $user = $employee->user;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'role' => ['nullable', 'string', Rule::in(array_keys($this->assignableRoles()))],
            'designation' => ['nullable', 'string', 'max:120'],
            'department' => ['nullable', 'string', 'max:120'],
            'joining_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'address' => ['nullable', 'string', 'max:500'],
            'status' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($employee, $user, $data, $tenant) {
            $user->update([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
            ]);

            if ((int) $tenant->owner_id !== (int) $user->id && ! empty($data['role'])) {
                $roleDefinition = AccessControl::tenantRoles()[$data['role']] ?? null;
                $role = Role::firstOrCreate(
                    ['tenant_id' => $tenant->id, 'slug' => $data['role']],
                    ['name' => $roleDefinition['name'] ?? str($data['role'])->headline()->toString(), 'is_system' => true]
                );
                if ($roleDefinition) {
                    $role->permissions()->sync(Permission::whereIn('slug', $roleDefinition['permissions'])->pluck('id'));
                }
                $user->roles()->sync([$role->id]);
            }

            $employee->update([
                'designation' => $data['designation'] ?? null,
                'department' => $data['department'] ?? null,
                'joining_date' => $data['joining_date'] ?? null,
                'salary' => $data['salary'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'status' => $request->boolean('status'),
            ]);

            if ($employee->status && $user->status !== 'active') {
                $user->update(['status' => 'active']);
            }
        });

        $logger->log('employee.updated', "Employee {$employee->user->name} updated", $employee);

        return redirect()->route('tenant.employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee, ActivityLogger $logger)
    {
        $tenant = app(TenantManager::class)->tenant();

        if ((int) $employee->user_id === (int) $tenant->owner_id) {
            return back()->with('error', 'The business owner cannot be removed.');
        }

        DB::transaction(function () use ($employee) {
            $employee->user?->update(['status' => 'inactive']);
            $employee->update(['status' => false]);
            $employee->delete();
        });

        $logger->log('employee.deleted', 'Employee removed', $employee);

        return back()->with('success', 'Employee access removed.');
    }

    protected function assignableRoles(): array
    {
        $roles = AccessControl::tenantRoles();
        unset($roles['business_owner']);

        return $roles;
    }
}
