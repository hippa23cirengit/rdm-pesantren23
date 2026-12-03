@props([
    'id',
    'title' => null,
    'maxWidth' => 'lg',
])

@php
    $widthClass = match ($maxWidth) {
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'xl' => 'max-w-xl',
        '2xl' => 'w-11/12 max-w-2xl',
        '4xl' => 'w-11/12 max-w-4xl',
        '5xl' => 'w-11/12 max-w-5xl',
        default => 'max-w-lg',
    };
@endphp

<dialog id="{{ $id }}" {{ $attributes->merge(['class' => 'modal']) }}>
    <div class="modal-box {{ $widthClass }} max-h-[90vh] overflow-y-auto border border-base-300 bg-base-100 p-5">
        @if ($title)
            <h3 class="border-b border-base-300 pb-3 text-base font-semibold text-base-content">
                {{ $title }}
            </h3>
        @endif

        <div class="py-3">
            {{ $slot }}
        </div>

        @isset($actions)
            <div class="modal-action mt-2 border-t border-base-300 pt-3">
                {{ $actions }}
            </div>
        @endisset
    </div>
    <form method="dialog" class="modal-backdrop">
        <button aria-label="Tutup dialog">Tutup</button>
    </form>
</dialog>
