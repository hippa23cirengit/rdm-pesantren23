@props([
    'title' => null,
    'subtitle' => null,
    'icon' => null,
])

<div {{ $attributes->merge(['class' => 'card rounded-box border border-base-300 bg-base-100']) }}>
    <div class="card-body gap-4 p-5">
        @if ($title || isset($actions))
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-base-300 pb-3">
                <div class="flex items-start gap-2.5">
                    @if ($icon)
                        <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-base-300 rdm-surface-low text-primary">
                            <x-ui.icon :name="$icon" class="h-4 w-4" />
                        </div>
                    @endif
                    <div>
                        @if ($title)
                            <h2 class="card-title text-base font-semibold text-base-content">{{ $title }}</h2>
                        @endif
                        @if ($subtitle)
                            <p class="mt-0.5 text-xs text-base-content/65">{{ $subtitle }}</p>
                        @endif
                    </div>
                </div>
                @isset($actions)
                    <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
                @endisset
            </div>
        @endif

        {{ $slot }}
    </div>
</div>
