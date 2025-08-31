@props([
    'variant' => 'brand', // brand | success | warning | danger | info | neutral
])

@php
    $map = [
        'brand' => 'badge badge-brand',
        'success' => 'badge badge-success',
        'warning' => 'badge badge-warning',
        'danger' => 'badge badge-danger',
        'info' => 'badge badge-info',
        'neutral' => 'badge',
    ];
    $classes = $map[$variant] ?? $map['neutral'];
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</span>

