<x-layouts::app title="Nilai Sumatif / Harian">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        @if ($activeAssignment !== null)
            @php($queryParams = ['mapel' => $activeAssignment->subject?->code, 'kelas' => $activeAssignment->classroom?->name])
            @include('grading.partials.context-tabs', ['section' => 'penilaian'])

            <x-ui.card :title="'Nilai Sumatif / Harian — ' . $activeAssignment->subject?->name . ' (' . $activeAssignment->classroom?->name . ')'" subtitle="Input nilai per lingkup materi / ulangan harian sebelum dirata-rata menjadi RPH" icon="edit">
                <x-slot:actions>
                    <x-ui.button :href="route('grading.index', $queryParams)" variant="ghost" size="sm" icon="arrow_left">
                        Kembali
                    </x-ui.button>
                    @if ($canEdit)
                        <x-ui.button :href="route('grading.sumatif.export', $activeAssignment)" variant="secondary" size="sm" outline icon="download">
                            Download Template / Export Excel
                        </x-ui.button>
                        <x-ui.button variant="secondary" size="sm" outline icon="upload" onclick="document.getElementById('modal-import-sumatif').showModal()">
                            Import Excel
                        </x-ui.button>
                        <x-ui.button variant="primary" size="sm" icon="plus" onclick="document.getElementById('modal-tambah-nh').showModal()">
                            Tambah Nilai Harian
                        </x-ui.button>
                    @else
                        <x-ui.button :href="route('grading.sumatif.export', $activeAssignment)" variant="secondary" size="sm" outline icon="download">
                            Export Excel
                        </x-ui.button>
                    @endif
                </x-slot:actions>

                @if ($assessments->isEmpty())
                    <x-ui.alert variant="info">Belum ada kolom penilaian harian. Klik "Tambah Nilai Harian" untuk membuat kolom pertama.</x-ui.alert>
                @else
                    <form method="POST" action="{{ route('grading.sumatif.save', $activeAssignment) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <x-ui.table zebra pinRows>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NISN</th>
                                    <th>Nama Santri</th>
                                    <th>L/P</th>
                                    @foreach ($assessments as $assessment)
                                        <th class="min-w-28">
                                            <div class="flex items-center justify-between gap-1">
                                                <span>{{ $assessment->title }}</span>
                                            </div>
                                        </th>
                                    @endforeach
                                    <th>Rerata (RPH)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows as $row)
                                    <tr>
                                        <td>{{ $row['no'] }}</td>
                                        <td class="font-mono text-xs">{{ $row['student']->nisn ?? $row['student']->nis }}</td>
                                        <td class="font-medium">{{ $row['student']->name }}</td>
                                        <td>{{ $row['student']->gender }}</td>
                                        @foreach ($assessments as $assessment)
                                            <td>
                                                <x-ui.input
                                                    name="scores[{{ $assessment->id }}][{{ $row['student']->id }}]"
                                                    type="number"
                                                    size="xs"
                                                    :value="$row['daily_scores'][$assessment->id] ?? ''"
                                                    min="0"
                                                    max="100"
                                                    :disabled="! $canEdit"
                                                />
                                            </td>
                                        @endforeach
                                        <td class="font-bold text-primary">{{ $row['rph'] ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ 5 + $assessments->count() }}" class="text-center text-sm text-base-content/60">Belum ada santri aktif di kelas ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </x-ui.table>

                        @if ($canEdit && $rows->isNotEmpty())
                            <div class="flex justify-end border-t border-base-300 pt-3">
                                <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan Nilai Sumatif</x-ui.button>
                            </div>
                        @endif
                    </form>

                    @if ($canEdit)
                        <div class="flex flex-wrap items-center gap-2 border-t border-base-300 pt-3">
                            <span class="text-xs text-base-content/60">Kelola Kolom:</span>
                            @foreach ($assessments as $assessment)
                                <form method="POST" action="{{ route('grading.sumatif.assessments.destroy', [$activeAssignment, $assessment]) }}" onsubmit="return confirm('Hapus kolom {{ $assessment->title }} beserta nilainya?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-ui.button type="submit" variant="ghost" size="xs" class="text-error">
                                        Hapus {{ $assessment->title }}
                                    </x-ui.button>
                                </form>
                            @endforeach
                        </div>
                    @endif
                @endif
            </x-ui.card>

            <x-ui.modal id="modal-tambah-nh" title="Tambah Kolom Nilai Harian / Sumatif">
                <form method="POST" action="{{ route('grading.sumatif.assessments.store', $activeAssignment) }}" class="space-y-3">
                    @csrf
                    <x-ui.input label="Judul Penilaian / Materi" name="title" :value="old('title')" placeholder="Contoh: Sumatif 4 - Bab Thaharah" required />
                    <x-ui.input label="Nilai Awal Default (Opsional)" name="default_score" type="number" :value="old('default_score')" min="0" max="100" placeholder="Kosongkan jika ingin diisi manual" />

                    <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                        <x-ui.button type="button" variant="ghost" onclick="document.getElementById('modal-tambah-nh').close()">Tutup</x-ui.button>
                        <x-ui.button type="submit" variant="primary">Buat Kolom</x-ui.button>
                    </div>
                </form>
            </x-ui.modal>

            <x-ui.modal id="modal-import-sumatif" title="Import Nilai Sumatif via Excel">
                <form method="POST" action="{{ route('grading.sumatif.import', $activeAssignment) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <x-ui.alert variant="info">
                        Unduh template Excel terlebih dahulu agar NIS santri dan kolom Sumatif terpasang rapi. Kolom sumatif baru pada Excel akan dibuat otomatis saat impor.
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
