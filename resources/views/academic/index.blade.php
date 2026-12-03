<x-layouts::app title="Pengaturan Akademik">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <div class="grid gap-4 lg:grid-cols-2">
            <x-ui.card title="Profil Madrasah" subtitle="Identitas lembaga untuk kop leger dan rapor">
                <x-slot:actions>
                    <x-ui.button :href="route('academic.school')" variant="ghost" size="xs">Ubah Profil</x-ui.button>
                    <x-ui.button variant="primary" size="xs" onclick="document.getElementById('modal-periode').showModal()">
                        Atur Periode Aktif
                    </x-ui.button>
                </x-slot:actions>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-base-content/60">Nama Madrasah</p>
                        <p class="text-sm font-semibold">{{ $school->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">NSM / NPSN</p>
                        <p class="text-sm font-medium">{{ $school->nsm ?? '—' }} / {{ $school->npsn ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">Mudir / Kepala Madrasah</p>
                        <p class="text-sm font-medium">{{ $school->mudir ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">Waka Kurikulum</p>
                        <p class="text-sm font-medium">{{ $school->curriculum_head ?? '—' }}</p>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card title="Periode, Bobot & Syarat Kenaikan" subtitle="Acuan perhitungan nilai otomatis">
                @if ($activePeriod !== null)
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <p class="text-xs text-base-content/60">Periode Aktif</p>
                            <p class="text-sm font-semibold">{{ $activePeriod->label() }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Titimangsa Rapor</p>
                            <p class="text-sm font-medium">{{ $activePeriod->report_date?->translatedFormat('d F Y') ?? 'Belum diatur' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Bobot Nilai (NH / PTS / PAS)</p>
                            <p class="text-sm font-medium">
                                {{ $activePeriod->default_weight_nh }}% / {{ $activePeriod->default_weight_pts }}% / {{ $activePeriod->default_weight_pas }}%
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Syarat Kenaikan Kelas</p>
                            <p class="text-xs text-base-content/80">
                                Hadir min {{ $activePeriod->min_attendance_percent }}%, maks {{ $activePeriod->max_unfinished_subjects }} mapel belum tuntas, sikap min {{ $activePeriod->min_attitude_score }}
                            </p>
                        </div>
                    </div>
                @else
                    <x-ui.alert variant="warning">Belum ada periode akademik aktif. Klik "Atur Periode Aktif" untuk memulai.</x-ui.alert>
                @endif
            </x-ui.card>
        </div>

        <x-ui.card title="Daftar Rombel & Wali Kelas" subtitle="Rombongan belajar aktif pada periode berjalan">
            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Rombel</th>
                        <th>Tingkat</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Santri</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classrooms as $classroom)
                        <tr>
                            <td class="font-semibold">{{ $classroom->name }}</td>
                            <td>Kelas {{ $classroom->grade_level }}</td>
                            <td>{{ $classroom->homeroomTeacher?->name ?? 'Belum ditentukan' }}</td>
                            <td>{{ $classroom->enrollments_count }} santri</td>
                            <td>
                                <x-ui.button :href="route('academic.assignments', ['kelas' => $classroom->id])" variant="ghost" size="xs">Atur Pengampu</x-ui.button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-sm text-base-content/60">Belum ada rombel pada periode aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.card title="Daftar Mata Pelajaran & Guru Pengampu" subtitle="Dikelompokkan berdasarkan master kelompok mata pelajaran">
            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelompok</th>
                        <th>Tingkat</th>
                        <th>KKM</th>
                        <th>Guru Pengampu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subjects as $subject)
                        <tr>
                            <td class="font-mono text-xs">{{ $subject->code }}</td>
                            <td class="font-medium">{{ $subject->name }}</td>
                            <td><x-ui.badge variant="neutral" size="xs">{{ $subject->group?->name ?? '—' }}</x-ui.badge></td>
                            <td>Kelas {{ $subject->grade_level }}</td>
                            <td class="font-semibold">{{ $subject->kkm }}</td>
                            <td class="text-xs">
                                @php
                                    $teacherLabels = $subject->teachingAssignments
                                        ->filter(fn ($assignment) => $assignment->teacher !== null)
                                        ->map(fn ($assignment) => $assignment->classroom?->name.': '.$assignment->teacher?->name)
                                        ->values();
                                @endphp
                                {{ $teacherLabels->isNotEmpty() ? $teacherLabels->implode(' | ') : 'Belum ditugaskan' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-sm text-base-content/60">Belum ada data mata pelajaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal id="modal-periode" title="Atur Periode Aktif & Kriteria Penilaian">
            <form method="POST" action="{{ route('academic.periods.store') }}" class="space-y-3">
                @csrf
                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.input label="Tahun Pelajaran" name="academic_year" :value="old('academic_year', $activePeriod?->academic_year ?? '2025/2026')" required />
                    <x-ui.select label="Semester" name="semester" required>
                        <option value="ganjil" @selected(old('semester', $activePeriod?->semester ?? 'ganjil') === 'ganjil')>Ganjil</option>
                        <option value="genap" @selected(old('semester', $activePeriod?->semester ?? 'ganjil') === 'genap')>Genap</option>
                    </x-ui.select>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <x-ui.input label="Bobot NH (%)" name="default_weight_nh" type="number" min="0" max="100" :value="old('default_weight_nh', $activePeriod?->default_weight_nh ?? 70)" required />
                    <x-ui.input label="Bobot PTS (%)" name="default_weight_pts" type="number" min="0" max="100" :value="old('default_weight_pts', $activePeriod?->default_weight_pts ?? 0)" required />
                    <x-ui.input label="Bobot PAS (%)" name="default_weight_pas" type="number" min="0" max="100" :value="old('default_weight_pas', $activePeriod?->default_weight_pas ?? 30)" required />
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <x-ui.input label="Hadir Min (%)" name="min_attendance_percent" type="number" min="0" max="100" :value="old('min_attendance_percent', $activePeriod?->min_attendance_percent ?? 80)" required />
                    <x-ui.input label="Maks Mapel < KKM" name="max_unfinished_subjects" type="number" min="0" max="30" :value="old('max_unfinished_subjects', $activePeriod?->max_unfinished_subjects ?? 2)" required />
                    <x-ui.input label="Sikap Min" name="min_attitude_score" type="number" min="0" max="100" :value="old('min_attitude_score', $activePeriod?->min_attitude_score ?? 70)" required />
                </div>

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button type="button" variant="ghost" onclick="document.getElementById('modal-periode').close()">Tutup</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan & Aktifkan</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts::app>
