@extends('layouts.tenant')

@section('title', 'Employees')
@section('heading', 'Employees')

@section('content')
<x-page-header title="Employees" subtitle="Team members, roles and access">
    @permission('employees.manage')
        <a href="{{ route('tenant.employees.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add employee</a>
    @endpermission
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name, email, employee number or designation">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="1" @selected(request('status') === '1')>Active</option>
                    <option value="0" @selected(request('status') === '0')>Inactive</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('tenant.employees.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($employees->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Employee</th><th>Employee no.</th><th>Designation</th><th>Role</th><th>Joined</th><th class="text-end">Salary</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($employees as $employee)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <x-avatar :name="$employee->user?->name ?? '?'" :image="$employee->user?->avatar" />
                                <div>
                                    <div class="fw-semibold">{{ $employee->user?->name ?? 'Removed user' }}</div>
                                    <div class="text-muted small">{{ $employee->user?->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small">{{ $employee->employee_no }}</td>
                        <td class="small">{{ $employee->designation ?? '—' }}</td>
                        <td class="small">{{ $employee->user?->roles->first()?->name ?? '—' }}</td>
                        <td class="small text-muted">{{ $employee->joining_date ? format_date($employee->joining_date) : '—' }}</td>
                        <td class="text-end">{{ $employee->salary ? format_money($employee->salary) : '—' }}</td>
                        <td><span class="badge badge-soft-{{ $employee->status ? 'success' : 'secondary' }}">{{ $employee->status ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                @permission('employees.manage')
                                    <a href="{{ route('tenant.employees.edit', $employee) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                    @if ((int) $employee->user_id !== (int) current_tenant()->owner_id)
                                        <form method="POST" action="{{ route('tenant.employees.destroy', $employee) }}" onsubmit="return confirm('Remove access for this employee?');">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-outline-danger" title="Remove"><i class="bi bi-person-x"></i></button>
                                        </form>
                                    @endif
                                @endpermission
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $employees->links() }}</div>
    @else
        <x-empty icon="bi-person-badge" title="No employees yet" message="Invite team members and assign roles to control what they can access.">
            @permission('employees.manage')
                <a href="{{ route('tenant.employees.create') }}" class="btn btn-primary btn-sm">Add your first employee</a>
            @endpermission
        </x-empty>
    @endif
</div>
@endsection
