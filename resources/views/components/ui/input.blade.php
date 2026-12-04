@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'hint' => null,
    'size' => 'sm',
    'required' => false,
    'revealable' => false,
])

@php
    $sizeClass = match ($size) {
        'xs' => 'input-xs',
        'md' => 'input-md',
        'lg' => 'input-lg',
        default => 'input-sm',
    };

    $errorKey = $name ?? $attributes->wire('model')->value();
    $hasError = isset($errors) && $errorKey && $errors->has($errorKey);
    $isHidden = $type === 'hidden';
    $canReveal = $revealable && $type === 'password';
    $inputId = $attributes->get('id') ?? ($name ? 'input-' . preg_replace('/[^a-zA-Z0-9_-]/', '-', $name) : null);
@endphp

@if ($isHidden)
    <input type="hidden" @if ($name) name="{{ $name }}" @endif {{ $attributes }} />
@else
    <fieldset class="fieldset min-w-0 w-full">
        @if ($label)
            <legend class="fieldset-legend text-xs font-medium text-base-content">
                {{ $label }}
                @if ($required)
                    <span class="text-error">*</span>
                @endif
            </legend>
        @endif

        <div class="{{ $canReveal ? 'relative flex items-center' : '' }}">
            <input
                type="{{ $type }}"
                @if ($inputId) id="{{ $inputId }}" @endif
                @if ($name) name="{{ $name }}" @endif
                {{ $attributes->merge([
                    'class' => trim('input input-bordered min-w-0 w-full ' . $sizeClass . ($canReveal ? ' pr-10' : '') . ($hasError ? ' input-error' : '')),
                ]) }}
            />
            @if ($canReveal && $inputId)
                <button
                    type="button"
                    aria-label="Tampilkan atau sembunyikan kata sandi"
                    data-toggle-password="{{ $inputId }}"
                    onclick="(function(btn){var input=document.getElementById('{{ $inputId }}');if(!input)return;var isPass=input.type==='password';input.type=isPass?'text':'password';btn.querySelector('[data-lamp-show]').classList.toggle('hidden',isPass);btn.querySelector('[data-lamp-hide]').classList.toggle('hidden',!isPass);})(this)"
                    class="absolute right-2.5 inline-flex h-7 w-7 items-center justify-center rounded text-base-content/60 hover:bg-base-200 hover:text-base-content"
                >
                    <span data-lamp-show><x-ui.icon name="lightbulb" class="h-4 w-4" /></span>
                    <span data-lamp-hide class="hidden text-primary"><x-ui.icon name="lightbulb_off" class="h-4 w-4" /></span>
                </button>
            @endif
        </div>

        @if ($hasError)
            <p class="label text-xs text-error">{{ $errors->first($errorKey) }}</p>
        @elseif ($hint)
            <p class="label text-xs text-base-content/60">{{ $hint }}</p>
        @endif
    </fieldset>
@endif
