@props([
    'label' => null,
    'name' => null,
    'value' => '1',
    'checked' => false,
])

<label class="label cursor-pointer justify-start gap-2 py-1">
    <input
        type="checkbox"
        @if ($name) name="{{ $name }}" @endif
        value="{{ $value }}"
        @checked($checked)
        {{ $attributes->merge(['class' => 'checkbox checkbox-primary checkbox-sm']) }}
    />
    @if ($label)
        <span class="label-text text-xs text-base-content">{{ $label }}</span>
    @endif
</label>
