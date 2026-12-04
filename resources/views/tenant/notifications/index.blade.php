@extends('layouts.tenant')

@section('title', 'Notifications')
@section('heading', 'Notifications')

@section('content')
<x-page-header title="Notifications" subtitle="Account, billing and business updates">
    @if ($notifications->whereNull('read_at')->count())
        <form method="POST" action="{{ route('tenant.notifications.read-all') }}">
            @csrf
            <button class="btn btn-outline-primary"><i class="bi bi-check2-all me-1"></i>Mark all as read</button>
        </form>
    @endif
</x-page-header>

<div class="card">
    @if ($notifications->count())
        <div class="list-group list-group-flush">
            @foreach ($notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $isUnread = $notification->read_at === null;
                @endphp
                <div class="list-group-item d-flex gap-3 {{ $isUnread ? 'bg-primary-subtle' : '' }}">
                    <span class="stat-icon {{ $isUnread ? 'icon-primary' : 'icon-secondary' }}" style="width:38px;height:38px;font-size:.9rem;">
                        <i class="bi {{ $data['icon'] ?? 'bi-bell' }}"></i>
                    </span>
                    <div class="flex-fill">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-semibold">{{ $data['title'] ?? 'Notification' }}</div>
                                <div class="text-muted small">{{ $data['message'] ?? '' }}</div>
                            </div>
                            <span class="text-muted small text-nowrap">{{ $notification->created_at?->diffForHumans() }}</span>
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            @if (! empty($data['url']))
                                <a href="{{ $data['url'] }}" class="btn btn-sm btn-outline-primary">View</a>
                            @endif
                            @if ($isUnread)
                                <form method="POST" action="{{ route('tenant.notifications.read', $notification->id) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-link text-decoration-none">Mark as read</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="card-body border-top">{{ $notifications->links() }}</div>
    @else
        <x-empty icon="bi-bell" title="You're all caught up" message="New notifications about billing, stock and account activity will appear here." />
    @endif
</div>
@endsection
