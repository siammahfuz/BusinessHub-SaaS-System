@extends('layouts.tenant')

@section('title', 'Support')
@section('heading', 'Support')

@section('content')
<x-page-header title="Support" subtitle="Get help from the {{ platform_name() }} team">
    @permission('support.create')
        <a href="{{ route('tenant.support.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New ticket</a>
    @endpermission
</x-page-header>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    @foreach (['open' => 'Open', 'in_progress' => 'In progress', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    @if ($tickets->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Ticket</th><th>Subject</th><th>Category</th><th>Priority</th><th>Status</th><th class="text-center">Replies</th><th>Updated</th><th class="text-end"></th></tr></thead>
                <tbody>
                @foreach ($tickets as $ticket)
                    <tr>
                        <td class="fw-semibold small">{{ $ticket->ticket_no }}</td>
                        <td>
                            <a href="{{ route('tenant.support.show', $ticket) }}" class="fw-semibold text-body">{{ $ticket->subject }}</a>
                            @if ($canSeeAll && $ticket->user)
                                <div class="text-muted small">opened by {{ $ticket->user->name }}</div>
                            @endif
                        </td>
                        <td class="small text-capitalize">{{ str_replace('_', ' ', $ticket->category) }}</td>
                        <td><span class="badge badge-soft-{{ $ticket->priorityColor() }}">{{ ucfirst($ticket->priority) }}</span></td>
                        <td><span class="badge badge-soft-{{ $ticket->statusColor() }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span></td>
                        <td class="text-center">{{ $ticket->replies_count }}</td>
                        <td class="small text-muted">{{ $ticket->last_reply_at?->diffForHumans() ?? format_date($ticket->created_at) }}</td>
                        <td class="text-end"><a href="{{ route('tenant.support.show', $ticket) }}" class="btn btn-sm btn-outline-secondary">Open</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top">{{ $tickets->links() }}</div>
    @else
        <x-empty icon="bi-life-preserver" title="No support tickets" message="Open a ticket when you need help with billing, setup or technical issues.">
            @permission('support.create')
                <a href="{{ route('tenant.support.create') }}" class="btn btn-primary btn-sm">Open a ticket</a>
            @endpermission
        </x-empty>
    @endif
</div>
@endsection
