@extends('layouts.admin')

@section('title', $ticket->ticket_no)
@section('heading', 'Support ticket')

@section('content')
<x-page-header :title="$ticket->subject" :subtitle="$ticket->ticket_no.' · '.($ticket->tenant?->name ?? 'Platform').' · '.ucfirst(str_replace('_', ' ', $ticket->category))">
    <a href="{{ route('admin.support.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Conversation</span>
                <span class="badge badge-soft-{{ $ticket->statusColor() }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span>
            </div>
            <div class="card-body">
                <div class="d-flex gap-3 mb-4 pb-3 border-bottom">
                    <x-avatar :name="$ticket->user?->name ?? 'User'" :image="$ticket->user?->avatar" />
                    <div class="flex-fill">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold">{{ $ticket->user?->name ?? 'User' }}</span>
                            <span class="text-muted small">{{ $ticket->created_at?->diffForHumans() }}</span>
                        </div>
                        <div class="small" style="white-space:pre-line;">{{ $ticket->message }}</div>
                    </div>
                </div>

                @forelse ($ticket->replies as $reply)
                    <div class="d-flex gap-3 {{ ! $loop->last ? 'mb-4 pb-3 border-bottom' : '' }}">
                        <x-avatar :name="$reply->user?->name ?? 'User'" :image="$reply->user?->avatar" />
                        <div class="flex-fill">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div>
                                    <span class="fw-semibold">{{ $reply->user?->name ?? 'User' }}</span>
                                    @if ($reply->is_staff)<span class="badge badge-soft-primary ms-2">Staff</span>@endif
                                </div>
                                <span class="text-muted small">{{ $reply->created_at?->diffForHumans() }}</span>
                            </div>
                            <div class="small" style="white-space:pre-line;">{{ $reply->message }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No replies yet.</p>
                @endforelse
            </div>

            @if ($ticket->status !== 'closed')
                <div class="card-body border-top">
                    <form method="POST" action="{{ route('admin.support.reply', $ticket) }}">
                        @csrf
                        <label class="form-label">Reply to customer</label>
                        <textarea name="message" rows="4" class="form-control" required placeholder="Type your response…"></textarea>
                        <button class="btn btn-primary mt-2"><i class="bi bi-send me-1"></i>Send reply</button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Ticket information</div>
            <div class="card-body">
                @foreach ([
                    ['Ticket', $ticket->ticket_no],
                    ['Tenant', $ticket->tenant?->name ?? 'Platform'],
                    ['Category', ucfirst(str_replace('_', ' ', $ticket->category))],
                    ['Priority', ucfirst($ticket->priority)],
                    ['Status', ucfirst(str_replace('_', ' ', $ticket->status))],
                    ['Opened by', $ticket->user?->name ?? '—'],
                    ['Opened', format_date($ticket->created_at)],
                    ['Last reply', $ticket->last_reply_at?->diffForHumans() ?? '—'],
                ] as [$label, $value])
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted small">{{ $label }}</span>
                        <span class="small fw-semibold text-end">{{ $value }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div class="card-header">Update status</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.support.status', $ticket) }}">
                    @csrf
                    <select name="status" class="form-select mb-2">
                        @foreach (['open' => 'Open', 'in_progress' => 'In progress', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $value => $label)
                            <option value="{{ $value }}" @selected($ticket->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary w-100">Update status</button>
                </form>
                @if ($ticket->tenant)
                    <a href="{{ route('admin.tenants.show', $ticket->tenant) }}" class="btn btn-outline-secondary w-100 mt-2"><i class="bi bi-buildings me-1"></i>View tenant</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
