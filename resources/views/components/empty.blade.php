@props(['icon' => 'bi-inbox', 'title' => 'Nothing here yet', 'message' => null])

<div class="empty-state">
    <div class="empty-icon"><i class="bi {{ $icon }}"></i></div>
    <h5 class="mb-1">{{ $title }}</h5>
    @if ($message)
        <p class="text-muted mb-3">{{ $message }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-2">{{ $slot }}</div>
    @endif
</div>
