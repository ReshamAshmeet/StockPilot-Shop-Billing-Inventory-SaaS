@props(['type' => 'gray'])

@php
    $colors = [
        'success' => 'badge-success',
        'danger' => 'badge-danger',
        'warning' => 'badge-warning',
        'info' => 'badge-info',
        'indigo' => 'bg-indigo-50 text-indigo-700',
        'gray' => 'bg-gray-100 text-gray-700',
    ];
    
    $colorClass = $colors[$type] ?? $colors['gray'];
@endphp

<span {{ $attributes->merge(['class' => "badge-pill $colorClass"]) }}>
    {{ $slot }}
</span>
