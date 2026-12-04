@php
    $toasts = [];

    if (session('status')) {
        $toasts[] = ['variant' => 'success', 'message' => (string) session('status')];
    }

    if (session('success')) {
        $toasts[] = ['variant' => 'success', 'message' => (string) session('success')];
    }

    if (session('info')) {
        $toasts[] = ['variant' => 'info', 'message' => (string) session('info')];
    }

    if (session('warning')) {
        $toasts[] = ['variant' => 'warning', 'message' => (string) session('warning')];
    }

    if (session('error')) {
        $toasts[] = ['variant' => 'error', 'message' => (string) session('error')];
    }

    if (isset($errors) && $errors->any()) {
        $uniqueErrors = array_values(array_unique($errors->all()));
        $firstError = $uniqueErrors[0] ?? $errors->first();
        $extraCount = max(0, count($uniqueErrors) - 1);
        $errorMessage = $extraCount > 0
            ? "{$firstError} (+{$extraCount} kesalahan lainnya)"
            : (string) $firstError;

        $toasts[] = ['variant' => 'error', 'message' => $errorMessage];
    }

    $stylesByVariant = [
        'success' => [
            'title' => 'Berhasil',
            'icon' => 'check_circle',
            'border' => 'border-l-success',
            'iconWrap' => 'bg-success/10 text-success',
            'bar' => 'bg-success',
        ],
        'warning' => [
            'title' => 'Perhatian',
            'icon' => 'warning',
            'border' => 'border-l-warning',
            'iconWrap' => 'bg-warning/15 text-warning',
            'bar' => 'bg-warning',
        ],
        'error' => [
            'title' => 'Gagal',
            'icon' => 'warning',
            'border' => 'border-l-error',
            'iconWrap' => 'bg-error/10 text-error',
            'bar' => 'bg-error',
        ],
        'info' => [
            'title' => 'Informasi',
            'icon' => 'info',
            'border' => 'border-l-info',
            'iconWrap' => 'bg-info/10 text-info',
            'bar' => 'bg-info',
        ],
    ];
@endphp

<div
    data-rdm-toast-stack
    aria-live="polite"
    aria-atomic="false"
    class="toast toast-top toast-end pointer-events-none fixed top-4 right-4 z-50 flex w-[calc(100vw-2rem)] max-w-sm flex-col gap-2.5 p-0"
>
    @foreach ($toasts as $toast)
        @php
            $variant = $toast['variant'];
            $style = $stylesByVariant[$variant] ?? $stylesByVariant['info'];
            $duration = $variant === 'error' ? 7500 : 6000;
        @endphp
        <div
            role="alert"
            data-rdm-toast-item
            data-toast-variant="{{ $variant }}"
            data-toast-duration="{{ $duration }}"
            style="--rdm-toast-duration: {{ $duration }}ms;"
            class="rdm-toast-item pointer-events-auto relative overflow-hidden rounded-box border border-base-300 border-l-4 {{ $style['border'] }} bg-base-100 shadow-lg transition-all duration-200"
        >
            <div class="flex items-start gap-3 p-3.5">
                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $style['iconWrap'] }}">
                    <x-ui.icon :name="$style['icon']" class="h-4 w-4" />
                </span>
                <div class="min-w-0 flex-1 space-y-0.5">
                    <p class="text-xs font-semibold text-base-content">{{ $style['title'] }}</p>
                    <p class="break-words text-xs leading-relaxed text-base-content/80">{{ $toast['message'] }}</p>
                </div>
                <button
                    type="button"
                    data-rdm-toast-close
                    aria-label="Tutup pemberitahuan"
                    class="btn btn-ghost btn-xs btn-square -mr-1 -mt-1 shrink-0 text-base-content/50 hover:text-base-content"
                >
                    <x-ui.icon name="close" class="h-3.5 w-3.5" />
                </button>
            </div>
            <div class="rdm-toast-progress h-0.5 w-full {{ $style['bar'] }}"></div>
        </div>
    @endforeach
</div>

@once
    <script>
        (function () {
            function bindToastItem(item) {
                if (!item || item.dataset.rdmToastBound === '1') {
                    return;
                }
                item.dataset.rdmToastBound = '1';

                var duration = parseInt(item.dataset.toastDuration || '6000', 10);
                var remaining = isNaN(duration) ? 6000 : duration;
                var startedAt = Date.now();
                var timerId = null;

                function dismiss() {
                    if (item.dataset.rdmToastClosed === '1') {
                        return;
                    }
                    item.dataset.rdmToastClosed = '1';
                    if (timerId) {
                        clearTimeout(timerId);
                    }
                    item.classList.add('is-leaving');
                    setTimeout(function () {
                        item.remove();
                    }, 220);
                }

                function startTimer() {
                    startedAt = Date.now();
                    timerId = setTimeout(dismiss, Math.max(remaining, 0));
                }

                item.addEventListener('mouseenter', function () {
                    if (timerId) {
                        clearTimeout(timerId);
                        timerId = null;
                        remaining = Math.max(0, remaining - (Date.now() - startedAt));
                    }
                });

                item.addEventListener('mouseleave', function () {
                    if (item.dataset.rdmToastClosed !== '1') {
                        startTimer();
                    }
                });

                var closeBtn = item.querySelector('[data-rdm-toast-close]');
                if (closeBtn) {
                    closeBtn.addEventListener('click', dismiss);
                }

                startTimer();
            }

            function initToasts() {
                document.querySelectorAll('[data-rdm-toast-item]').forEach(bindToastItem);
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initToasts);
            } else {
                initToasts();
            }

            document.addEventListener('livewire:navigated', initToasts);
        })();
    </script>
@endonce
