@props(['name' => '', 'size' => 'avatar', 'image' => null])

@if ($image)
    <img src="{{ asset('storage/'.$image) }}" alt="{{ $name }}" class="{{ $size }}" style="object-fit:cover;border-radius:50%;">
@else
    <span class="{{ $size }}">{{ strtoupper(substr(trim($name) ?: 'U', 0, 2)) }}</span>
@endif
