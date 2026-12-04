@props([
    'variant' => 'info',
])

@php
    $variantClass = match ($variant) {
        'success' => 'alert-success',
        'warning' => 'alert-warning',
        'error' => 'alert-error',
        default => 'alert-info',
    };

    $iconName = match ($variant) {
        'success' => 'check_circle',
        'warning', 'error' => 'warning',
        default => 'info',
    };
@endphp

<div role="alert" {{ $attributes->merge(['class' => "alert alert-soft {$variantClass} border border-base-300 py-2.5 text-sm"]) }}>
    <x-ui.icon :name="$iconName" class="h-4 w-4 shrink-0" />
    <span>{{ $slot }}</span>
</div>
