@extends('layouts.admin')

@section('title', 'Contact messages')
@section('heading', 'Contact messages')

@section('content')
<x-page-header title="Contact messages" subtitle="Enquiries submitted through the public contact form">
    <span class="badge badge-soft-{{ $unread ? 'warning' : 'success' }} align-self-center">{{ $unread }} unread</span>
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Name, email or subject">
            </div>
            <div class="col-md-4">
                <label class="form-label">Read status</label>
                <select name="read" class="form-select">
                    <option value="">All messages</option>
                    <option value="0" @selected(request('read') === '0')>Unread only</option>
                    <option value="1" @selected(request('read') === '1')>Read only</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($messages->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>From</th><th>Subject</th><th>Received</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($messages as $message)
                    <tr class="{{ $message->is_read ? '' : 'fw-semibold' }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar-initials">{{ strtoupper(\Illuminate\Support\Str::substr($message->name, 0, 1)) }}</span>
                                <div>
                                    <div class="{{ $message->is_read ? '' : 'fw-semibold' }}">{{ $message->name }}</div>
                                    <div class="text-muted small fw-normal">{{ $message->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('admin.messages.show', $message) }}" class="text-body text-decoration-none">{{ $message->subject }}</a>
                            <div class="text-muted small fw-normal text-truncate" style="max-width:420px;">{{ \Illuminate\Support\Str::limit($message->message, 90) }}</div>
                        </td>
                        <td class="small text-muted fw-normal">{{ $message->created_at?->diffForHumans() }}</td>
                        <td><span class="badge badge-soft-{{ $message->is_read ? 'secondary' : 'warning' }}">{{ $message->is_read ? 'Read' : 'Unread' }}</span></td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.messages.show', $message) }}" class="btn btn-outline-secondary" title="Open"><i class="bi bi-envelope-open"></i></a>
                                <form method="POST" action="{{ route('admin.messages.read', $message) }}">
                                    @csrf
                                    <button class="btn btn-outline-primary" title="{{ $message->is_read ? 'Mark unread' : 'Mark read' }}"><i class="bi bi-{{ $message->is_read ? 'envelope' : 'check2' }}"></i></button>
                                </form>
                                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $messages->links() }}</div>
    @else
        <x-empty icon="bi-envelope" title="No contact messages" message="Messages sent through the public contact form will appear here." />
    @endif
</div>
@endsection
