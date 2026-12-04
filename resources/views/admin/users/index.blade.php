@extends('layouts.admin')

@section('title', 'Platform users')
@section('heading', 'Platform users')

@section('content')
<x-page-header title="Platform users" subtitle="Administrators and staff who manage the platform">
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New platform user</a>
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name or email">
            </div>
            <div class="col-md-4">
                <label class="form-label">Role</label>
                <select name="role" class="form-select">
                    <option value="">All roles</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->slug }}" @selected(request('role') === $role->slug)>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($users->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>User</th><th>Role</th><th>Status</th><th>Last login</th><th>Joined</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <x-avatar :name="$user->name" :image="$user->avatar" />
                                <div>
                                    <div class="fw-semibold">{{ $user->name }}</div>
                                    <div class="text-muted small">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small">{{ $user->roles->first()?->name ?? '—' }}</td>
                        <td><span class="badge badge-soft-{{ $user->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($user->status) }}</span></td>
                        <td class="small text-muted">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never' }}</td>
                        <td class="small text-muted">{{ format_date($user->created_at) }}</td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.status', $user) }}">
                                        @csrf
                                        <button class="btn btn-outline-{{ $user->status === 'active' ? 'danger' : 'success' }}" title="{{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                            <i class="bi bi-{{ $user->status === 'active' ? 'pause-circle' : 'play-circle' }}"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $users->links() }}</div>
    @else
        <x-empty icon="bi-person-gear" title="No platform users" message="Create an administrator to help manage the platform." />
    @endif
</div>
@endsection
