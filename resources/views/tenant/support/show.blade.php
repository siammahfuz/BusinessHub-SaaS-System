@extends('layouts.tenant')

@section('title', $ticket->ticket_no)
@section('heading', 'Support ticket')

@section('content')
<x-page-header :title="$ticket->subject" :subtitle="$ticket->ticket_no.' · '.ucfirst(str_replace('_', ' ', $ticket->category))">
    <a href="{{ route('tenant.support.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    @if ($ticket->status !== 'closed')
        <form method="POST" action="{{ route('tenant.support.close', $ticket) }}" onsubmit="return confirm('Close this ticket?');">
            @csrf
            <button class="btn btn-outline-danger"><i class="bi bi-x-circle me-1"></i>Close ticket</button>
        </form>
    @endif
</x-page-header>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Conversation</span>
                <span class="badge badge-soft-{{ $ticket->statusColor() }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span>
            </div>
            <div class="card-body">
                @forelse ($ticket->replies as $reply)
                    <div class="d-flex gap-3 {{ ! $loop->last ? 'mb-4 pb-3 border-bottom' : '' }}">
                        <x-avatar :name="$reply->user?->name ?? 'Support'" :image="$reply->user?->avatar" />
                        <div class="flex-fill">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div>
                                    <span class="fw-semibold">{{ $reply->user?->name ?? 'User' }}</span>
                                    @if ($reply->is_staff)
                                        <span class="badge badge-soft-primary ms-2">Support</span>
                                    @endif
                                </div>
                                <span class="text-muted small">{{ $reply->created_at?->diffForHumans() }}</span>
                            </div>
                            <div class="small" style="white-space:pre-line;">{{ $reply->message }}</div>
                        </div>
                    </div>
                @empty
                    <x-empty icon="bi-chat-dots" title="No replies yet" message="Support replies will appear here." />
                @endforelse
            </div>
            @if ($ticket->status !== 'closed')
                <div class="card-body border-top">
                    <form method="POST" action="{{ route('tenant.support.reply', $ticket) }}">
                        @csrf
                        <label class="form-label">Add a reply</label>
                        <textarea name="message" rows="4" class="form-control" required placeholder="Type your message…"></textarea>
                        <button class="btn btn-primary mt-2"><i class="bi bi-send me-1"></i>Send reply</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Ticket information</div>
            <div class="card-body">
                @foreach ([
                    ['Ticket', $ticket->ticket_no],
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
    </div>
</div>
@endsection
