<x-layouts::app title="Bobot Penilaian">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        @if ($activeAssignment !== null)
            @php($weights = $activeAssignment->weightPercentages())
            @include('grading.partials.context-tabs', ['section' => 'bobot'])

            <x-ui.card :title="'Bobot Nilai — ' . $activeAssignment->subject?->name . ' (' . $activeAssignment->classroom?->name . ')'" subtitle="Pengaturan jam mengajar per minggu dan proporsi komponen nilai rapor" icon="sliders">
                <form method="POST" action="{{ route('grading.weights.update', $activeAssignment) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="max-w-xs">
                        <x-ui.input label="Jumlah Jam Perminggu" name="weekly_hours" type="number" min="1" max="20" :value="old('weekly_hours', $activeAssignment->weekly_hours)" :disabled="! $canEdit" required />
                    </div>

                    <div class="space-y-3 rounded-box border border-base-300 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-base-content/70">Bobot Nilai</p>

                        <x-ui.alert variant="info">
                            Untuk komponen yang tidak diselenggarakan (misalnya PTS atau SAS), isi nilai rasio bobot dengan 0.
                        </x-ui.alert>

                        <div class="grid gap-4 md:grid-cols-3">
                            <div>
                                <x-ui.input label="Sumatif / Nilai Harian (Rasio)" name="weight_nh" type="number" min="0" max="100" :value="old('weight_nh', $activeAssignment->weight_nh)" :disabled="! $canEdit" required />
                                <p class="mt-1 text-xs text-base-content/70">Bobot saat ini: <strong>{{ $weights['nh'] }}%</strong></p>
                            </div>
                            <div>
                                <x-ui.input label="PTS (Rasio Opsional)" name="weight_pts" type="number" min="0" max="100" :value="old('weight_pts', $activeAssignment->weight_pts)" :disabled="! $canEdit" required />
                                <p class="mt-1 text-xs text-base-content/70">Bobot saat ini: <strong>{{ $weights['pts'] }}%</strong></p>
                            </div>
                            <div>
                                <x-ui.input label="PAS / SAS (Rasio)" name="weight_pas" type="number" min="0" max="100" :value="old('weight_pas', $activeAssignment->weight_pas)" :disabled="! $canEdit" required />
                                <p class="mt-1 text-xs text-base-content/70">Bobot saat ini: <strong>{{ $weights['pas'] }}%</strong></p>
                            </div>
                        </div>
                    </div>

                    @if ($canEdit)
                        <div class="flex justify-end">
                            <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan Bobot</x-ui.button>
                        </div>
                    @endif
                </form>
            </x-ui.card>
        @else
            <x-ui.card title="Bobot Penilaian">
                <x-ui.alert variant="warning">Belum ada penugasan mengajar pada periode aktif.</x-ui.alert>
            </x-ui.card>
        @endif
    </div>
</x-layouts::app>
