@if ($activeAssignment !== null)
    @php
        $queryParams = [
            'mapel' => $activeAssignment->subject?->code,
            'kelas' => $activeAssignment->classroom?->name,
        ];
        $currentSection = $section ?? 'penilaian';
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3 rounded-box border border-base-300 bg-base-100 p-3">
        <div class="flex flex-wrap items-center gap-2">
            <x-ui.button
                :href="route('grading.index', array_merge($queryParams, ['tab' => 'beranda']))"
                :variant="$currentSection === 'beranda' ? 'primary' : 'ghost'"
                size="sm"
                icon="menu_book"
            >
                Beranda Kelas
            </x-ui.button>
            <x-ui.button
                :href="route('grading.weights', $queryParams)"
                :variant="$currentSection === 'bobot' ? 'primary' : 'ghost'"
                size="sm"
                icon="sliders"
            >
                Bobot
            </x-ui.button>
            <x-ui.button
                :href="route('grading.index', $queryParams)"
                :variant="$currentSection === 'penilaian' ? 'primary' : 'ghost'"
                size="sm"
                icon="fact_check"
            >
                Penilaian
            </x-ui.button>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs">
            @if ($assignments->count() > 1)
                <form method="GET" action="{{ route($currentSection === 'bobot' ? 'grading.weights' : 'grading.index') }}" class="flex items-center gap-2">
                    <x-ui.select name="mapel" size="xs" onchange="this.form.submit()">
                        @foreach ($assignments as $item)
                            @if ($item->classroom_id === $activeAssignment->classroom_id)
                                <option value="{{ $item->subject?->code }}" @selected($item->id === $activeAssignment->id)>
                                    {{ $item->subject?->name }} ({{ $item->classroom?->name }})
                                </option>
                            @endif
                        @endforeach
                    </x-ui.select>
                    <x-ui.input type="hidden" name="kelas" :value="$activeAssignment->classroom?->name" />
                </form>
            @endif

            <span class="font-semibold text-base-content">{{ $activeAssignment->subject?->name }} • {{ $activeAssignment->classroom?->name }}</span>
            <x-ui.badge variant="neutral" size="xs">KKM {{ $activeAssignment->subject?->kkmForGrade($activeAssignment->classroom?->grade_level) }}</x-ui.badge>
            @if ($activeAssignment->status === 'submitted')
                <x-ui.badge variant="success" size="xs">Terkirim</x-ui.badge>
            @else
                <x-ui.badge variant="warning" size="xs">Belum Dikirim</x-ui.badge>
            @endif
        </div>
    </div>
@endif
