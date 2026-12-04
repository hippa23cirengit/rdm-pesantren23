<x-layouts::app title="Detail Santri">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        <x-ui.card :title="$student->name" :subtitle="'NIS: ' . $student->nis . ($student->nisn ? ' • NISN: ' . $student->nisn : '')" icon="groups">
            <x-slot:actions>
                <x-ui.button :href="route('students.index')" variant="ghost" size="xs" icon="arrow_left">Kembali</x-ui.button>
                <x-ui.button :href="route('students.edit', $student)" variant="primary" size="xs" icon="edit">Ubah Data</x-ui.button>
            </x-slot:actions>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="space-y-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-base-content/60">Identitas Pribadi</p>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <p class="text-xs text-base-content/60">Jenis Kelamin</p>
                            <p class="text-sm font-medium">{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Tempat, Tanggal Lahir</p>
                            <p class="text-sm font-medium">{{ $student->birthLabel() }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Agama</p>
                            <p class="text-sm font-medium">{{ $student->religion ?? 'Islam' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Status Keluarga / Anak Ke</p>
                            <p class="text-sm font-medium">
                                {{ $student->family_status ?? '—' }}{{ $student->birth_order ? ' (Anak ke-' . $student->birth_order . ')' : '' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Telpon Santri</p>
                            <p class="text-sm font-medium">{{ $student->phone ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Status Santri</p>
                            <p class="mt-0.5">
                                @if ($student->status === 'active')
                                    <x-ui.badge variant="success" size="xs">Aktif</x-ui.badge>
                                @elseif ($student->status === 'graduated')
                                    <x-ui.badge variant="primary" size="xs">Alumni (Lulus)</x-ui.badge>
                                @else
                                    <x-ui.badge variant="warning" size="xs">Mutasi Keluar</x-ui.badge>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">Alamat Santri</p>
                        <p class="text-sm font-medium">{{ $student->address ?? '—' }}</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-base-content/60">Penerimaan & Keluarga</p>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <p class="text-xs text-base-content/60">Sekolah Asal</p>
                            <p class="text-sm font-medium">{{ $student->origin_school ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Diterima Tanggal / Kelas</p>
                            <p class="text-sm font-medium">
                                {{ $student->accepted_date?->format('d/m/Y') ?? '—' }}
                                @if ($student->accepted_grade)
                                    • Kelas {{ $student->accepted_grade }}
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Nama & Pekerjaan Ayah</p>
                            <p class="text-sm font-medium">{{ $student->father_name ?? '—' }} ({{ $student->father_job ?? '—' }})</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Nama & Pekerjaan Ibu</p>
                            <p class="text-sm font-medium">{{ $student->mother_name ?? '—' }} ({{ $student->mother_job ?? '—' }})</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">Alamat Orang Tua</p>
                        <p class="text-sm font-medium">{{ $student->parent_address ?? '—' }}</p>
                    </div>
                    <div class="border-t border-base-300 pt-2">
                        <p class="text-xs text-base-content/60">Data Wali</p>
                        <p class="text-sm font-medium">
                            {{ $student->guardian_name ?? '—' }}
                            @if ($student->guardian_job)
                                ({{ $student->guardian_job }})
                            @endif
                        </p>
                        @if ($student->guardian_address)
                            <p class="text-xs text-base-content/70">{{ $student->guardian_address }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card title="Riwayat Penempatan Kelas" subtitle="Daftar rombel yang pernah diikuti oleh santri">
            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Rombel</th>
                        <th>Status Penempatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($student->enrollments as $enrollment)
                        <tr>
                            <td>{{ $enrollment->period?->label() ?? '—' }}</td>
                            <td class="font-semibold">{{ $enrollment->classroom?->name ?? '—' }}</td>
                            <td>
                                @if ($enrollment->is_active)
                                    <x-ui.badge variant="success" size="xs">Aktif</x-ui.badge>
                                @else
                                    <x-ui.badge variant="neutral" size="xs">Selesai</x-ui.badge>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-sm text-base-content/60">Belum ada riwayat penempatan kelas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-ui.table>
        </x-ui.card>
    </div>
</x-layouts::app>
