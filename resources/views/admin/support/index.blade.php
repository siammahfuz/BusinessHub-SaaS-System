@extends('layouts.admin')

@section('title', 'Support tickets')
@section('heading', 'Support tickets')

@section('content')
<x-page-header title="Support tickets" subtitle="Help tenants with billing, setup and technical issues" />

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3"><x-stat label="Open" :value="$summary['open']" icon="bi-envelope-open" color="primary" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="In progress" :value="$summary['in_progress']" icon="bi-arrow-repeat" color="info" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Resolved" :value="$summary['resolved']" icon="bi-check-circle" color="success" /></div>
    <div class="col-sm-6 col-xl-3"><x-stat label="Urgent" :value="$summary['urgent']" icon="bi-exclamation-triangle" color="danger" /></div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Ticket, subject or tenant">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach (['open' => 'Open', 'in_progress' => 'In progress', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Priority</label>
                <select name="priority" class="form-select">
                    <option value="">All priorities</option>
                    @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('priority') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button class="btn btn-primary flex-fill"><i class="bi bi-search"></i></button>
                <a href="{{ route('admin.support.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($tickets->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Ticket</th><th>Tenant</th><th>Subject</th><th>Priority</th><th>Status</th><th class="text-center">Replies</th><th>Updated</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @foreach ($tickets as $ticket)
                    <tr>
                        <td class="small fw-semibold">{{ $ticket->ticket_no }}</td>
                        <td class="small">{{ $ticket->tenant?->name ?? 'Platform' }}</td>
                        <td>
                            <a href="{{ route('admin.support.show', $ticket) }}" class="fw-semibold text-body text-decoration-none">{{ $ticket->subject }}</a>
                            <div class="text-muted small">by {{ $ticket->user?->name ?? '—' }}</div>
                        </td>
                        <td><span class="badge badge-soft-{{ $ticket->priorityColor() }}">{{ ucfirst($ticket->priority) }}</span></td>
                        <td><span class="badge badge-soft-{{ $ticket->statusColor() }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></td>
                        <td class="text-center">{{ $ticket->replies_count }}</td>
                        <td class="small text-muted">{{ $ticket->last_reply_at?->diffForHumans() ?? format_date($ticket->created_at) }}</td>
                        <td class="text-end"><a href="{{ route('admin.support.show', $ticket) }}" class="btn btn-sm btn-outline-secondary">Open</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $tickets->links() }}</div>
    @else
        <x-empty icon="bi-life-preserver" title="No support tickets" message="Support requests from tenants will appear here." />
    @endif
</div>
@endsection
