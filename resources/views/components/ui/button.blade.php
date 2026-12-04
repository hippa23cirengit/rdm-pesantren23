@props([
    'variant' => 'primary',
    'size' => 'sm',
    'outline' => false,
    'type' => 'button',
    'href' => null,
    'icon' => null,
])

@php
    $variantClass = match ($variant) {
        'secondary' => 'btn-secondary',
        'accent' => 'btn-accent',
        'neutral' => 'btn-neutral',
        'info' => 'btn-info',
        'success' => 'btn-success',
        'warning' => 'btn-warning',
        'error' => 'btn-error',
        'ghost' => 'btn-ghost',
        default => 'btn-primary',
    };

    $sizeClass = match ($size) {
        'xs' => 'btn-xs',
        'md' => 'btn-md',
        'lg' => 'btn-lg',
        default => 'btn-sm',
    };

    $classes = trim(implode(' ', array_filter([
        'btn font-medium',
        $variantClass,
        $sizeClass,
        $outline ? 'btn-outline' : null,
    ])));
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <x-ui.icon :name="$icon" class="h-4 w-4 shrink-0" />
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <x-ui.icon :name="$icon" class="h-4 w-4 shrink-0" />
        @endif
        {{ $slot }}
    </button>
@endif
