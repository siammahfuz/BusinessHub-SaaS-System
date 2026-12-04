@props(['label' => null, 'color' => 'primary', 'icon' => null, 'value' => null, 'trend' => null, 'trendUp' => true, 'meta' => null])

<div class="card stat-card h-100">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <div class="stat-label">{{ $label }}</div>
                <div class="stat-value">{{ $value ?? $slot }}</div>
                @if ($trend)
                    <div class="stat-trend {{ $trendUp ? 'text-success' : 'text-danger' }}">
                        <i class="bi {{ $trendUp ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i> {{ $trend }}
                    </div>
                @endif
                @if ($meta)
                    <div class="stat-meta text-muted small mt-1">{{ $meta }}</div>
                @endif
            </div>
            @if ($icon)
                <span class="stat-icon icon-{{ $color }}"><i class="bi {{ $icon }}"></i></span>
            @endif
        </div>
    </div>
</div>
