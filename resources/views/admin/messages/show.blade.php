@extends('layouts.admin')

@section('title', $message->subject)
@section('heading', 'Contact message')

@section('content')
<x-page-header :title="$message->subject" :subtitle="'From ' . $message->name . ' · ' . $message->created_at?->format('M j, Y g:i A')">
    <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</x-page-header>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Message</span>
                <span class="badge badge-soft-{{ $message->is_read ? 'secondary' : 'warning' }}">{{ $message->is_read ? 'Read' : 'Unread' }}</span>
            </div>
            <div class="card-body">
                <div class="d-flex gap-3 mb-4 pb-3 border-bottom">
                    <span class="avatar-initials">{{ strtoupper(\Illuminate\Support\Str::substr($message->name, 0, 1)) }}</span>
                    <div>
                        <div class="fw-semibold">{{ $message->name }}</div>
                        <div class="text-muted small">{{ $message->email }}@if($message->phone) · {{ $message->phone }}@endif</div>
                    </div>
                </div>
                <div class="small" style="white-space:pre-line;">{{ $message->message }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">Details</div>
            <div class="card-body">
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted small">Received</span><span class="small text-end">{{ format_date($message->created_at) }}</span></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted small">Email</span><span class="small text-end text-break">{{ $message->email }}</span></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted small">Phone</span><span class="small text-end">{{ $message->phone ?? '—' }}</span></div>
                <div class="d-flex justify-content-between py-2"><span class="text-muted small">Status</span><span class="small text-end">{{ $message->is_read ? 'Read' : 'Unread' }}</span></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Actions</div>
            <div class="card-body d-grid gap-2">
                <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}" class="btn btn-primary"><i class="bi bi-reply me-1"></i>Reply by email</a>
                <form method="POST" action="{{ route('admin.messages.read', $message) }}">
                    @csrf
                    <button class="btn btn-outline-secondary w-100"><i class="bi bi-{{ $message->is_read ? 'envelope' : 'check2' }} me-1"></i>Mark as {{ $message->is_read ? 'unread' : 'read' }}</button>
                </form>
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?');">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger w-100"><i class="bi bi-trash me-1"></i>Delete message</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
