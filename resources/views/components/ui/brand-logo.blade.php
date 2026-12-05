@props([
    'logoUrl' => null,
    'alt' => 'Logo Lembaga',
    'sizeClass' => 'h-9 w-9',
    'iconClass' => 'h-5 w-5',
])

@if (is_string($logoUrl) && $logoUrl !== '')
    <img
        src="{{ $logoUrl }}"
        alt="{{ $alt }}"
        {{ $attributes->merge(['class' => "{$sizeClass} shrink-0 object-contain"]) }}
    />
@else
    <span
        aria-label="{{ $alt }}"
        {{ $attributes->merge(['class' => "{$sizeClass} flex shrink-0 items-center justify-center rounded-box border border-primary/20 bg-primary/10 text-primary"]) }}
    >
        <x-ui.icon name="school" :class="$iconClass" />
    </span>
@endif
