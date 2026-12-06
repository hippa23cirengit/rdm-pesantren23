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

        @php
            $sameClassAssignments = $assignments->where('classroom_id', $activeAssignment->classroom_id)->values();
            $switcherRoute = match (true) {
                request()->routeIs('grading.weights') => 'grading.weights',
                request()->routeIs('grading.sumatif') => 'grading.sumatif',
                request()->routeIs('grading.sas') => 'grading.sas',
                default => 'grading.index',
            };
        @endphp
        <div class="flex flex-wrap items-center gap-2 text-xs">
            @if ($sameClassAssignments->count() > 1)
                <form method="GET" action="{{ route($switcherRoute) }}" class="flex items-center gap-2">
                    <x-ui.select name="mapel" size="xs" onchange="this.form.submit()">
                        @foreach ($sameClassAssignments as $item)
                            <option value="{{ $item->subject?->code }}" @selected($item->id === $activeAssignment->id)>
                                {{ $item->subject?->name }} ({{ $item->classroom?->name }})
                            </option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.input type="hidden" name="kelas" :value="$activeAssignment->classroom?->name" />
                    @if ($currentSection === 'beranda')
                        <x-ui.input type="hidden" name="tab" value="beranda" />
                    @endif
                </form>
            @else
                <span class="font-semibold text-base-content">{{ $activeAssignment->subject?->name }} • {{ $activeAssignment->classroom?->name }}</span>
            @endif

            <x-ui.badge variant="neutral" size="sm" class="font-semibold">KKM {{ $activeAssignment->subject?->kkmForGrade($activeAssignment->classroom?->grade_level) }}</x-ui.badge>
            @if ($activeAssignment->status === 'submitted')
                <x-ui.badge variant="success" size="sm" :soft="false" class="gap-1 px-2.5 font-semibold">
                    <x-ui.icon name="check_circle" class="h-3.5 w-3.5" />
                    Terkirim
                </x-ui.badge>
            @else
                <x-ui.badge variant="warning" size="sm" :soft="false" class="gap-1 px-2.5 font-semibold">
                    <x-ui.icon name="warning" class="h-3.5 w-3.5" />
                    Belum Dikirim
                </x-ui.badge>
            @endif
        </div>
    </div>
@endif
