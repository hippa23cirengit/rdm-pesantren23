<x-layouts::app title="Bobot Penilaian">
    <div class="space-y-4">
        @include('grading.partials.context-tabs', ['section' => 'bobot'])

        <x-ui.card title="Bobot Nilai — {{ $activeAssignment['subject'] }} ({{ $activeAssignment['classroom'] }})" subtitle="Pengaturan jam mengajar per minggu dan proporsi komponen nilai rapor">
            <div class="max-w-xs">
                <x-ui.input label="Jumlah Jam Perminggu" name="hours_per_week" type="number" :value="$activeAssignment['hours_per_week']" />
            </div>

            <div class="space-y-3 rounded-box border border-base-300 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-base-content/70">Bobot Nilai</p>

                <x-ui.alert variant="info">
                    Untuk komponen yang tidak diselenggarakan (misalnya PTS atau SAS), isi nilai rasio bobot dengan 0.
                </x-ui.alert>

                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <x-ui.input label="Sumatif / Nilai Harian (Rasio)" name="sumatif_ratio" type="number" :value="$activeAssignment['weights']['sumatif_ratio']" />
                        <p class="mt-1 text-xs text-base-content/70">Bobot: <strong>{{ $activeAssignment['weights']['sumatif_percent'] }}%</strong></p>
                    </div>
                    <div>
                        <x-ui.input label="PTS (Rasio Opsional)" name="pts_ratio" type="number" :value="$activeAssignment['weights']['pts_ratio']" />
                        <p class="mt-1 text-xs text-base-content/70">Bobot: <strong>{{ $activeAssignment['weights']['pts_percent'] }}%</strong></p>
                    </div>
                    <div>
                        <x-ui.input label="PAS / SAS (Rasio)" name="sas_ratio" type="number" :value="$activeAssignment['weights']['sas_ratio']" />
                        <p class="mt-1 text-xs text-base-content/70">Bobot: <strong>{{ $activeAssignment['weights']['sas_percent'] }}%</strong></p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <x-ui.button variant="primary" size="sm">Simpan Bobot (Prototipe)</x-ui.button>
            </div>
        </x-ui.card>
    </div>
</x-layouts::app>
