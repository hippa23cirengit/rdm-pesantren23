<x-layouts::app title="Catatan Rilis">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-box border border-base-300 bg-base-100 p-4">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base font-bold text-base-content">Apa yang Baru di Versi {{ $activeVersion }}</h2>
                    <x-ui.badge variant="primary" size="xs">Versi Aktif v{{ $activeVersion }}</x-ui.badge>
                </div>
                <p class="text-xs text-base-content/70">
                    Catatan pembaruan resmi aplikasi {{ $schoolBrand->resolvedAppName() }} {{ $schoolBrand->name }} ({{ $totalCount }} rilis tercatat).
                </p>
            </div>
            <x-ui.button :href="route('dashboard')" variant="ghost" size="sm" icon="arrow_left">
                Kembali ke Beranda
            </x-ui.button>
        </div>

        @if ($currentRelease !== null)
            <x-ui.card
                :title="$schoolBrand->resolvedAppName() . ' v' . $currentRelease['version']"
                :subtitle="$currentRelease['summary'] . ' — Dirilis ' . $currentRelease['formatted_date']"
                icon="assignment"
            >
                <x-slot:actions>
                    <div class="flex flex-wrap items-center gap-1.5">
                        <x-ui.badge :variant="$currentRelease['type_variant']" size="xs">{{ $currentRelease['type_label'] }}</x-ui.badge>
                        <x-ui.badge variant="success" size="xs">Terpasang</x-ui.badge>
                    </div>
                </x-slot:actions>

                <div class="space-y-4 text-sm text-base-content/85">
                    @if ($currentRelease['changed'] !== [])
                        <div class="space-y-1.5">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-primary">Pembaruan Utama</h3>
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($currentRelease['changed'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($currentRelease['improvements'] !== [])
                        <div class="space-y-1.5">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-base-content/70">Peningkatan</h3>
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($currentRelease['improvements'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </x-ui.card>
        @else
            <x-ui.alert variant="info">Belum ada catatan rilis yang tercatat untuk versi {{ $activeVersion }}.</x-ui.alert>
        @endif

        @if ($previousReleases !== [])
            <div class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-base-content/60">
                        Riwayat Pembaruan Sebelumnya ({{ $previousLimit }} Versi Terakhir)
                    </h3>
                    @if ($hiddenPreviousCount > 0)
                        <span class="text-xs text-base-content/50">
                            Menampilkan {{ count($previousReleases) }} dari {{ $totalPreviousCount }} arsip rilis sebelumnya
                        </span>
                    @endif
                </div>

                @foreach ($previousReleases as $release)
                    <x-ui.card
                        :title="'v' . $release['version'] . ' — ' . $release['summary']"
                        :subtitle="'Dirilis ' . $release['formatted_date']"
                        icon="calendar"
                    >
                        <x-slot:actions>
                            <x-ui.badge :variant="$release['type_variant']" size="xs">{{ $release['type_label'] }}</x-ui.badge>
                        </x-slot:actions>

                        <div class="space-y-3 text-xs leading-relaxed text-base-content/80">
                            @if ($release['changed'] !== [])
                                <div class="space-y-1">
                                    <p class="font-semibold text-base-content">Pembaruan Utama</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        @foreach ($release['changed'] as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if ($release['improvements'] !== [])
                                <div class="space-y-1">
                                    <p class="font-semibold text-base-content/80">Peningkatan</p>
                                    <ul class="list-disc space-y-1 pl-5">
                                        @foreach ($release['improvements'] as $item)
                                            <li>{{ $item }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </x-ui.card>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts::app>
