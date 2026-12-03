@props([
    'id' => null,
    'label' => 'Aksi',
    'variant' => 'ghost',
    'size' => 'xs',
])

@php
    $dropdownId = $id ?? 'dropdown-'.\Illuminate\Support\Str::ulid();
    $anchorName = '--anchor-'.preg_replace('/[^a-zA-Z0-9_-]/', '-', $dropdownId);
@endphp

<x-ui.button
    :variant="$variant"
    :size="$size"
    popovertarget="{{ $dropdownId }}"
    style="anchor-name: {{ $anchorName }};"
>
    {{ $label }}
</x-ui.button>

<ul
    popover
    id="{{ $dropdownId }}"
    style="position-anchor: {{ $anchorName }};"
    {{ $attributes->merge(['class' => 'dropdown dropdown-end menu w-44 rounded-box border border-base-300 bg-base-100 p-1.5 text-xs']) }}
>
    {{ $slot }}
</ul>
