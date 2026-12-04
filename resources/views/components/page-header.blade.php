@props(['title' => null, 'subtitle' => null])

<div class="page-heading">
    <div>
        @if ($title)
            <h1>{{ $title }}</h1>
        @endif
        @if ($subtitle)
            <div class="subtitle">{{ $subtitle }}</div>
        @endif
    </div>
    @if (! $slot->isEmpty())
        <div class="d-flex flex-wrap gap-2">{{ $slot }}</div>
    @endif
</div>
