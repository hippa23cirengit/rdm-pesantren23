@php
    $queryParams = [
        'mapel' => $activeAssignment['code'],
        'kelas' => $activeAssignment['classroom'],
    ];
    $currentSection = $section ?? 'penilaian';
@endphp

<div class="flex flex-wrap items-center justify-between gap-3 rounded-box border border-base-300 bg-base-100 p-3">
    <div class="flex flex-wrap items-center gap-2">
        <x-ui.button
            :href="route('grading.index', array_merge($queryParams, ['tab' => 'beranda']))"
            :variant="$currentSection === 'beranda' ? 'primary' : 'ghost'"
            size="sm"
        >
            Beranda Kelas
        </x-ui.button>
        <x-ui.button
            :href="route('grading.weights', $queryParams)"
            :variant="$currentSection === 'bobot' ? 'primary' : 'ghost'"
            size="sm"
        >
            Bobot
        </x-ui.button>
        <x-ui.button
            :href="route('grading.index', $queryParams)"
            :variant="$currentSection === 'penilaian' ? 'primary' : 'ghost'"
            size="sm"
        >
            Penilaian
        </x-ui.button>
    </div>

    <div class="flex flex-wrap items-center gap-2 text-xs">
        <span class="font-semibold text-base-content">{{ $activeAssignment['subject'] }} • {{ $activeAssignment['classroom'] }}</span>
        <x-ui.badge variant="neutral" size="xs">KKM {{ $activeAssignment['kkm'] }}</x-ui.badge>
        @if ($activeAssignment['status'] === 'Terkirim')
            <x-ui.badge variant="success" size="xs">Terkirim</x-ui.badge>
        @else
            <x-ui.badge variant="warning" size="xs">Belum Dikirim</x-ui.badge>
        @endif
    </div>
</div>
