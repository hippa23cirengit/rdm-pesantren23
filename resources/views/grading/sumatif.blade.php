<x-layouts::app title="Nilai Sumatif / Harian">
    <div class="space-y-4">
        @if ($activeAssignment !== null)
            @php
                $queryParams = ['mapel' => $activeAssignment->subject?->code, 'kelas' => $activeAssignment->classroom?->name];
                $defaultKkm = $activeAssignment->subject?->kkmForGrade($activeAssignment->classroom?->grade_level) ?? 75;
                $nextTpNumber = ((int) ($assessments->max('sort_order') ?? 0)) + 1;

                $assessmentsPayload = $assessments->map(static function ($assessment) use ($activeAssignment, $rows, $defaultKkm): array {
                    $scoresMap = [];
                    foreach ($rows as $row) {
                        $sid = (string) $row['student']->id;
                        $val = $row['daily_scores'][$assessment->id] ?? null;
                        $scoresMap[$sid] = $val !== null ? (string) $val : '';
                    }

                    return [
                        'id' => $assessment->id,
                        'title' => $assessment->title,
                        'tp_number' => (int) ($assessment->sort_order ?? 1),
                        'material_summary' => (string) ($assessment->material_summary ?? ''),
                        'threshold_score' => (int) ($assessment->threshold_score ?? $defaultKkm),
                        'update_url' => route('grading.sumatif.assessments.update', [$activeAssignment, $assessment]),
                        'scores' => $scoresMap,
                    ];
                })->keyBy('id');

                $emptyScoresMap = $rows->mapWithKeys(static fn (array $row): array => [(string) $row['student']->id => ''])->all();
            @endphp

            @include('grading.partials.context-tabs', ['section' => 'penilaian'])

            <div
                x-data="{
                    storeUrl: @js(route('grading.sumatif.assessments.store', $activeAssignment)),
                    defaultKkm: @js($defaultKkm),
                    nextTpNumber: @js($nextTpNumber),
                    emptyScores: @js($emptyScoresMap),
                    assessmentsById: @js($assessmentsPayload),
                    studentIds: @js($rows->map(static fn (array $row): string => (string) $row['student']->id)->values()->all()),
                    studentSearchMap: @js($rows->mapWithKeys(static fn (array $row): array => [(string) $row['student']->id => mb_strtolower(($row['student']->nisn ?? $row['student']->nis ?? '') . ' ' . $row['student']->name)])->all()),
                    isEditing: false,
                    editingTitle: '',
                    formAction: @js(route('grading.sumatif.assessments.store', $activeAssignment)),
                    tpNumber: @js($nextTpNumber),
                    materialSummary: '',
                    thresholdScore: @js($defaultKkm),
                    bulkScore: '',
                    search: '',
                    scores: { ...@js($emptyScoresMap) },
                    openCreate() {
                        this.isEditing = false;
                        this.editingTitle = '';
                        this.formAction = this.storeUrl;
                        this.tpNumber = this.nextTpNumber;
                        this.materialSummary = '';
                        this.thresholdScore = this.defaultKkm;
                        this.bulkScore = '';
                        this.search = '';
                        this.scores = { ...this.emptyScores };
                        document.getElementById('modal-tambah-nh').showModal();
                    },
                    openEdit(id) {
                        const item = this.assessmentsById[id];
                        if (!item) return;
                        this.isEditing = true;
                        this.editingTitle = item.title;
                        this.formAction = item.update_url;
                        this.tpNumber = item.tp_number;
                        this.materialSummary = item.material_summary;
                        this.thresholdScore = item.threshold_score;
                        this.bulkScore = '';
                        this.search = '';
                        this.scores = { ...this.emptyScores, ...item.scores };
                        document.getElementById('modal-tambah-nh').showModal();
                    },
                    get intervals() {
                        const raw = parseInt(this.thresholdScore, 10);
                        const kktp = isNaN(raw) ? this.defaultKkm : Math.max(1, Math.min(98, raw));
                        const totalPassed = 100 - kktp + 1;
                        const cukupWidth = Math.max(1, Math.floor(totalPassed / 3));
                        const cukupMax = Math.min(98, kktp + cukupWidth - 1);
                        const baikMin = cukupMax + 1;
                        const remaining = Math.max(2, 100 - cukupMax);
                        const baikWidth = Math.max(1, Math.round(remaining / 2));
                        const baikMax = Math.min(99, baikMin + baikWidth - 1);
                        const sangatBaikMin = baikMax + 1;
                        return {
                            belumMax: kktp - 1,
                            cukupMin: kktp,
                            cukupMax,
                            baikMin,
                            baikMax,
                            sangatBaikMin,
                        };
                    },
                    matchesStudent(studentId) {
                        const q = this.search.trim().toLowerCase();
                        if (q === '') return true;
                        return (this.studentSearchMap[studentId] || '').includes(q);
                    },
                    applyBulkScore() {
                        const raw = String(this.bulkScore ?? '').trim();
                        if (raw === '') return;
                        const num = parseInt(raw, 10);
                        if (isNaN(num) || num < 0 || num > 100) return;
                        this.studentIds.forEach((sid) => {
                            if (this.matchesStudent(sid)) {
                                this.scores[sid] = String(num);
                            }
                        });
                    },
                    achievementLabel(raw) {
                        if (raw === '' || raw === null || raw === undefined) return '—';
                        const val = parseInt(raw, 10);
                        if (isNaN(val)) return '—';
                        const iv = this.intervals;
                        if (val <= iv.belumMax) return 'Belum Tercapai';
                        if (val <= iv.cukupMax) return 'Cukup';
                        if (val <= iv.baikMax) return 'Baik';
                        return 'Sangat Baik';
                    },
                    achievementBadgeClass(raw) {
                        const label = this.achievementLabel(raw);
                        if (label === 'Belum Tercapai') return 'badge-error';
                        if (label === 'Cukup') return 'badge-warning';
                        if (label === 'Baik') return 'badge-info';
                        if (label === 'Sangat Baik') return 'badge-success';
                        return 'badge-ghost';
                    }
                }"
                class="space-y-4"
            >
                <x-ui.card :title="'Nilai Sumatif / Harian — ' . $activeAssignment->subject?->name . ' (' . $activeAssignment->classroom?->name . ')'" subtitle="Input nilai per TP / Lingkup Materi sebelum dirata-rata menjadi RPH" icon="edit">
                    <x-slot:actions>
                        <x-ui.button :href="route('grading.index', $queryParams)" variant="ghost" size="sm" icon="arrow_left">
                            Kembali
                        </x-ui.button>
                        @if ($canEdit)
                            <x-ui.dropdown id="aksi-excel-sumatif" label="Excel" variant="secondary" size="sm" class="w-56">
                                <li>
                                    <a href="{{ route('grading.sumatif.export', $activeAssignment) }}">
                                        <x-ui.icon name="download" class="h-3.5 w-3.5" />
                                        Download Template / Export
                                    </a>
                                </li>
                                <li>
                                    <x-ui.button
                                        type="button"
                                        variant="ghost"
                                        size="xs"
                                        class="w-full justify-start font-normal"
                                        onclick="document.getElementById('modal-import-sumatif').showModal()"
                                    >
                                        <x-ui.icon name="upload" class="h-3.5 w-3.5" />
                                        Import Nilai Excel
                                    </x-ui.button>
                                </li>
                            </x-ui.dropdown>
                            <x-ui.button type="button" variant="primary" size="sm" icon="plus" x-on:click="openCreate()">
                                Tambah Nilai
                            </x-ui.button>
                        @else
                            <x-ui.button :href="route('grading.sumatif.export', $activeAssignment)" variant="secondary" size="sm" outline icon="download">
                                Export Excel
                            </x-ui.button>
                        @endif
                    </x-slot:actions>

                    @if ($assessments->isEmpty())
                        <x-ui.alert variant="info">Belum ada penilaian harian / TP. Klik "Tambah Nilai" untuk menambahkan TP/Lingkup Materi pertama beserta nilai santri.</x-ui.alert>
                    @else
                        <form method="POST" action="{{ route('grading.sumatif.save', $activeAssignment) }}" class="space-y-3">
                            @csrf
                            @method('PUT')

                            <x-ui.table zebra pinRows>
                                <thead>
                                    <tr>
                                        <th class="w-10 text-center">No</th>
                                        <th class="whitespace-nowrap">NISN</th>
                                        <th class="whitespace-nowrap">Nama Santri</th>
                                        <th class="w-12 text-center">L/P</th>
                                        @foreach ($assessments as $assessment)
                                            <th class="text-center" title="{{ $assessment->material_summary ?? $assessment->title }}">
                                                <div class="inline-flex items-center justify-center gap-0.5 whitespace-nowrap">
                                                    <span>{{ $assessment->title }}</span>
                                                    @if ($canEdit)
                                                        <x-ui.button
                                                            type="button"
                                                            variant="ghost"
                                                            size="xs"
                                                            class="btn-square h-6 w-6 min-h-0 px-0 text-primary"
                                                            title="Ubah {{ $assessment->title }}"
                                                            aria-label="Ubah {{ $assessment->title }}"
                                                            x-on:click="openEdit({{ $assessment->id }})"
                                                        >
                                                            <x-ui.icon name="edit" class="h-3.5 w-3.5" />
                                                        </x-ui.button>
                                                        <x-ui.button
                                                            type="button"
                                                            variant="ghost"
                                                            size="xs"
                                                            class="btn-square h-6 w-6 min-h-0 px-0 text-error"
                                                            title="Hapus {{ $assessment->title }}"
                                                            aria-label="Hapus {{ $assessment->title }}"
                                                            data-confirm-target="hapus-tp-{{ $assessment->id }}"
                                                            data-confirm="Hapus {{ $assessment->title }} beserta seluruh nilainya?"
                                                            data-confirm-title="Hapus Penilaian Sumatif"
                                                            data-confirm-label="Ya, Hapus"
                                                        >
                                                            <x-ui.icon name="trash" class="h-3.5 w-3.5" />
                                                        </x-ui.button>
                                                    @endif
                                                </div>
                                            </th>
                                        @endforeach
                                        <th class="whitespace-nowrap text-center">Rerata (RPH)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rows as $row)
                                        <tr>
                                            <td class="text-center tabular-nums">{{ $row['no'] }}</td>
                                            <td class="whitespace-nowrap font-mono text-xs tabular-nums">{{ $row['student']->nisn ?? $row['student']->nis ?? '—' }}</td>
                                            <td class="whitespace-nowrap font-medium">{{ $row['student']->name }}</td>
                                            <td class="text-center">{{ $row['student']->gender }}</td>
                                            @foreach ($assessments as $assessment)
                                                @php
                                                    $tpScore = $row['daily_scores'][$assessment->id] ?? null;
                                                    $tpThreshold = (int) ($assessment->threshold_score ?? $defaultKkm);
                                                @endphp
                                                <td class="text-center">
                                                    <div class="mx-auto w-14">
                                                        <x-ui.input
                                                            name="scores[{{ $assessment->id }}][{{ $row['student']->id }}]"
                                                            type="text"
                                                            inputmode="numeric"
                                                            pattern="[0-9]*"
                                                            maxlength="3"
                                                            autocomplete="off"
                                                            size="xs"
                                                            class="px-1 text-center font-mono tabular-nums {{ $tpScore !== null && $tpScore < $tpThreshold ? 'font-semibold text-error' : '' }}"
                                                            :value="$tpScore ?? ''"
                                                            :disabled="! $canEdit"
                                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3)"
                                                        />
                                                    </div>
                                                </td>
                                            @endforeach
                                            <td class="text-center font-bold text-primary tabular-nums">{{ $row['rph'] ?? '—' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ 5 + $assessments->count() }}" class="text-center text-sm text-base-content/60">Belum ada santri aktif di kelas ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </x-ui.table>

                            @if ($canEdit && $rows->isNotEmpty())
                                <div class="flex justify-end pt-1">
                                    <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan Nilai Sumatif</x-ui.button>
                                </div>
                            @endif
                        </form>

                        @if ($canEdit)
                            @foreach ($assessments as $assessment)
                                <form
                                    id="hapus-tp-{{ $assessment->id }}"
                                    method="POST"
                                    action="{{ route('grading.sumatif.assessments.destroy', [$activeAssignment, $assessment]) }}"
                                    class="hidden"
                                >
                                    @csrf
                                    @method('DELETE')
                                </form>
                            @endforeach
                        @endif
                    @endif
                </x-ui.card>

                <x-ui.modal id="modal-tambah-nh" title="Tambah Nilai" maxWidth="4xl">
                    <form method="POST" x-bind:action="formAction" class="space-y-3">
                        @csrf
                        <x-ui.input type="hidden" name="_method" value="PUT" x-bind:disabled="!isEditing" />

                        <div x-cloak x-show="isEditing" class="flex items-center gap-2">
                            <x-ui.badge variant="info" size="xs">
                                <span x-text="'Mode Ubah — ' + editingTitle"></span>
                            </x-ui.badge>
                        </div>

                        <div class="flex flex-col gap-4 lg:flex-row lg:items-stretch">
                            <div class="min-w-0 flex-1 space-y-2.5">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="text-xs font-medium text-base-content">TP/LM Ke <span class="text-error">*</span></span>
                                    <div class="w-24">
                                        <x-ui.input
                                            name="tp_number"
                                            type="number"
                                            size="sm"
                                            min="1"
                                            max="99"
                                            x-model="tpNumber"
                                            required
                                        />
                                    </div>
                                    <x-ui.badge variant="neutral" size="xs">
                                        <span x-text="'Kolom: TP ' + (tpNumber || 1)"></span>
                                    </x-ui.badge>
                                </div>

                                <x-ui.textarea
                                    label="Ringkasan TP/Lingkup Materi"
                                    name="material_summary"
                                    rows="3"
                                    x-model="materialSummary"
                                    placeholder="Contoh: kondisi bangsa arab sebelum adanya islam"
                                />
                            </div>

                            <div class="shrink-0 space-y-2.5 rounded-box border border-base-300 bg-base-200/40 p-3 lg:w-72">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-medium text-base-content">Nilai Batas Ketercapaian</span>
                                    <div class="w-20 shrink-0">
                                        <x-ui.input
                                            name="threshold_score"
                                            type="number"
                                            size="xs"
                                            min="1"
                                            max="98"
                                            x-model.number="thresholdScore"
                                        />
                                    </div>
                                </div>

                                <div class="space-y-1 border-t border-base-300 pt-2 text-xs">
                                    <p class="text-[11px] font-semibold uppercase tracking-wide text-base-content/60">Interval</p>
                                    <div class="flex items-center justify-between gap-3 whitespace-nowrap">
                                        <span class="font-semibold text-error">Belum Tercapai</span>
                                        <span class="font-mono font-semibold tabular-nums" x-text="'0 - ' + intervals.belumMax">0 - 74</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-3 whitespace-nowrap">
                                        <span class="font-semibold text-warning">Cukup</span>
                                        <span class="font-mono font-semibold tabular-nums" x-text="intervals.cukupMin + ' - ' + intervals.cukupMax">75 - 82</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-3 whitespace-nowrap">
                                        <span class="font-semibold text-info">Baik</span>
                                        <span class="font-mono font-semibold tabular-nums" x-text="intervals.baikMin + ' - ' + intervals.baikMax">83 - 91</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-3 whitespace-nowrap">
                                        <span class="font-semibold text-success">Sangat Baik</span>
                                        <span class="font-mono font-semibold tabular-nums" x-text="intervals.sangatBaikMin + ' - 100'">92 - 100</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-base-300 pt-2.5">
                            <span class="text-xs text-base-content/70">
                                Isi kotak pada header <strong>Nilai</strong> untuk mengisi nilai serentak ke seluruh santri.
                            </span>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-medium text-base-content/80">Cari:</span>
                                <div class="w-52">
                                    <x-ui.input
                                        size="xs"
                                        x-model="search"
                                        x-on:keydown.enter.prevent
                                        placeholder="NISN atau nama santri..."
                                    />
                                </div>
                            </div>
                        </div>

                        <div class="max-h-[45vh] overflow-y-auto">
                            <x-ui.table zebra pinRows>
                                <thead>
                                    <tr>
                                        <th class="w-10 text-center">No</th>
                                        <th class="w-32 whitespace-nowrap">NISN</th>
                                        <th>Nama</th>
                                        <th class="w-12 text-center">L/P</th>
                                        <th class="w-36">
                                            <div class="flex items-center gap-1.5">
                                                <span>Nilai</span>
                                                <div class="w-16">
                                                    <x-ui.input
                                                        type="text"
                                                        inputmode="numeric"
                                                        pattern="[0-9]*"
                                                        maxlength="3"
                                                        autocomplete="off"
                                                        size="xs"
                                                        class="px-1 text-center font-mono tabular-nums"
                                                        placeholder="00"
                                                        x-model="bulkScore"
                                                        x-on:input="bulkScore = String(bulkScore).replace(/[^0-9]/g, '').slice(0, 3); applyBulkScore()"
                                                        x-on:keydown.enter.prevent
                                                    />
                                                </div>
                                            </div>
                                        </th>
                                        <th class="w-32 whitespace-nowrap">Ketercapaian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rows as $row)
                                        @php($sid = (string) $row['student']->id)
                                        <tr x-show="matchesStudent('{{ $sid }}')">
                                            <td class="text-center tabular-nums">{{ $row['no'] }}</td>
                                            <td class="whitespace-nowrap font-mono text-xs tabular-nums">{{ $row['student']->nisn ?? $row['student']->nis ?? '—' }}</td>
                                            <td class="font-medium">{{ $row['student']->name }}</td>
                                            <td class="text-center">{{ $row['student']->gender }}</td>
                                            <td>
                                                <div class="w-20">
                                                    <x-ui.input
                                                        name="scores[{{ $row['student']->id }}]"
                                                        type="text"
                                                        inputmode="numeric"
                                                        pattern="[0-9]*"
                                                        maxlength="3"
                                                        autocomplete="off"
                                                        size="xs"
                                                        class="px-1 text-center font-mono tabular-nums"
                                                        placeholder="0 - 100"
                                                        x-model="scores['{{ $sid }}']"
                                                        x-on:input="scores['{{ $sid }}'] = String(scores['{{ $sid }}'] ?? '').replace(/[^0-9]/g, '').slice(0, 3)"
                                                    />
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap">
                                                <span
                                                    class="badge badge-xs font-medium"
                                                    x-bind:class="achievementBadgeClass(scores['{{ $sid }}'])"
                                                    x-text="achievementLabel(scores['{{ $sid }}'])"
                                                >—</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-sm text-base-content/60">Belum ada santri aktif pada rombel ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </x-ui.table>
                        </div>

                        <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                            <x-ui.button type="button" variant="ghost" onclick="document.getElementById('modal-tambah-nh').close()">Tutup</x-ui.button>
                            <x-ui.button type="submit" variant="primary" icon="save">Simpan Nilai</x-ui.button>
                        </div>
                    </form>
                </x-ui.modal>
            </div>

            <x-ui.modal id="modal-import-sumatif" title="Import Nilai Sumatif via Excel">
                <form method="POST" action="{{ route('grading.sumatif.import', $activeAssignment) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <x-ui.alert variant="info">
                        Unduh template Excel terlebih dahulu agar NISN santri dan kolom Sumatif terpasang rapi. Kolom sumatif baru pada Excel akan dibuat otomatis saat impor.
                    </x-ui.alert>

                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-box border border-base-300 bg-base-200/40 p-3">
                        <span class="text-xs text-base-content/80">1. Unduh template kelas ini (.xlsx):</span>
                        <x-ui.button :href="route('grading.sumatif.export', $activeAssignment)" variant="secondary" size="xs" outline>
                            Download Template Excel
                        </x-ui.button>
                    </div>

                    <x-ui.input label="2. Unggah File Excel (.xlsx / .csv)" name="excel_file" type="file" accept=".xlsx,.csv" required />

                    <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                        <x-ui.button type="button" variant="ghost" onclick="document.getElementById('modal-import-sumatif').close()">Tutup</x-ui.button>
                        <x-ui.button type="submit" variant="primary">Mulai Import Nilai</x-ui.button>
                    </div>
                </form>
            </x-ui.modal>
        @else
            <x-ui.card title="Nilai Sumatif / Harian">
                <x-ui.alert variant="warning">Belum ada penugasan mengajar pada periode aktif.</x-ui.alert>
            </x-ui.card>
        @endif
    </div>
</x-layouts::app>
