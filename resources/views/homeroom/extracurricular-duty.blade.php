<x-layouts::app title="Tugas Tambahan — Ekstrakurikuler">
    <div class="space-y-4">
        @if ($activeExtracurricular === null)
            <x-ui.card title="Penilaian Pembina Ekstrakurikuler">
                <x-ui.alert variant="warning">Belum ada kegiatan ekstrakurikuler yang terdaftar.</x-ui.alert>
            </x-ui.card>
        @else
            <x-ui.card :title="'Penilaian Pembina Ekstrakurikuler — ' . $activeExtracurricular->name" subtitle="Input nilai dan predikat peserta kegiatan ekstrakurikuler" icon="sports_martial_arts">
                <x-slot:actions>
                    @if ($myExtracurriculars->count() > 1)
                        <form method="GET" action="{{ route('homeroom.extracurricular-duty') }}" class="flex items-center gap-2">
                            <x-ui.select name="ekskul" size="xs" onchange="this.form.submit()">
                                @foreach ($myExtracurriculars as $ekskul)
                                    <option value="{{ $ekskul->id }}" @selected($ekskul->id === $activeExtracurricular->id)>
                                        {{ $ekskul->name }}
                                    </option>
                                @endforeach
                            </x-ui.select>
                        </form>
                    @endif
                    <x-ui.button variant="secondary" size="sm" outline onclick="document.getElementById('modal-tambah-peserta-ekskul').showModal()">
                        Tambah Peserta
                    </x-ui.button>
                </x-slot:actions>

                <form method="POST" action="{{ route('homeroom.extracurricular-duty.save', $activeExtracurricular) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <x-ui.table zebra>
                        <thead>
                            <tr>
                                <th>NIS</th>
                                <th>Nama Santri</th>
                                <th>Rombel</th>
                                <th class="w-28">Nilai Angka</th>
                                <th class="w-40">Predikat</th>
                                <th>Keterangan</th>
                                <th class="w-24">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($extracurricularMembers as $member)
                                @php($currentEnrollment = $member->student?->enrollments?->first())
                                <tr>
                                    <td class="font-mono text-xs">{{ $member->student?->nis ?? '—' }}</td>
                                    <td class="font-medium">{{ $member->student?->name ?? '—' }}</td>
                                    <td><x-ui.badge variant="neutral" size="xs">{{ $currentEnrollment?->classroom?->name ?? '—' }}</x-ui.badge></td>
                                    <td>
                                        <x-ui.input
                                            name="records[{{ $member->id }}][score]"
                                            type="number"
                                            size="xs"
                                            :value="$member->score ?? ''"
                                            min="0"
                                            max="100"
                                        />
                                    </td>
                                    <td>
                                        <x-ui.select name="records[{{ $member->id }}][predicate]" size="xs">
                                            <option value="Sangat Baik" @selected($member->predicate === 'Sangat Baik')>Sangat Baik</option>
                                            <option value="Baik" @selected($member->predicate === 'Baik' || $member->predicate === null)>Baik</option>
                                            <option value="Cukup" @selected($member->predicate === 'Cukup')>Cukup</option>
                                            <option value="Kurang" @selected($member->predicate === 'Kurang')>Kurang</option>
                                        </x-ui.select>
                                    </td>
                                    <td>
                                        <x-ui.input
                                            name="records[{{ $member->id }}][note]"
                                            size="xs"
                                            :value="$member->note ?? ''"
                                            placeholder="Catatan keaktifan..."
                                        />
                                    </td>
                                    <td>
                                        <x-ui.button
                                            type="button"
                                            variant="ghost"
                                            size="xs"
                                            class="text-error"
                                            onclick="if (confirm('Keluarkan santri ini dari ekstrakurikuler?')) document.getElementById('hapus-peserta-ekskul-{{ $member->id }}').submit()"
                                        >
                                            Keluarkan
                                        </x-ui.button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-sm text-base-content/60">Belum ada peserta pada ekstrakurikuler ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </x-ui.table>

                    @if ($extracurricularMembers->isNotEmpty())
                        <div class="flex justify-end border-t border-base-300 pt-3">
                            <x-ui.button type="submit" variant="primary" size="sm">Simpan Nilai Ekskul</x-ui.button>
                        </div>
                    @endif
                </form>

                @foreach ($extracurricularMembers as $member)
                    <form
                        id="hapus-peserta-ekskul-{{ $member->id }}"
                        method="POST"
                        action="{{ route('homeroom.extracurricular-duty.remove', [$activeExtracurricular, $member]) }}"
                        class="hidden"
                    >
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach
            </x-ui.card>

            <x-ui.modal id="modal-tambah-peserta-ekskul" title="Tambah Peserta Ekstrakurikuler">
                <form method="POST" action="{{ route('homeroom.extracurricular-duty.enroll', $activeExtracurricular) }}" class="space-y-3">
                    @csrf
                    <x-ui.select label="Pilih Santri" name="student_id" placeholder="Pilih santri aktif" required>
                        @foreach ($availableStudentsForExtracurricular as $enrollment)
                            <option value="{{ $enrollment->student_id }}">
                                {{ $enrollment->student?->name }} ({{ $enrollment->classroom?->name }})
                            </option>
                        @endforeach
                    </x-ui.select>

                    <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                        <x-ui.button type="button" variant="ghost" onclick="document.getElementById('modal-tambah-peserta-ekskul').close()">Tutup</x-ui.button>
                        <x-ui.button type="submit" variant="primary">Daftarkan Peserta</x-ui.button>
                    </div>
                </form>
            </x-ui.modal>
        @endif
    </div>
</x-layouts::app>
