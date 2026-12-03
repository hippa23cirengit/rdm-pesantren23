<x-layouts::app title="Data Santri">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Daftar Santri Aktif & Riwayat Mutasi" subtitle="Kelola biodata lengkap santri aktif dan penempatan rombel sesuai periode berjalan">
            <x-slot:actions>
                <x-ui.button :href="route('students.alumni')" variant="secondary" size="sm" outline>
                    Alumni & Mutasi
                </x-ui.button>
                <x-ui.button variant="secondary" size="sm" outline onclick="document.getElementById('modal-import-santri').showModal()">
                    Import Excel
                </x-ui.button>
                <x-ui.button variant="primary" size="sm" onclick="document.getElementById('modal-tambah-santri').showModal()">
                    Tambah Santri
                </x-ui.button>
            </x-slot:actions>

            <form method="GET" action="{{ route('students.index') }}" class="flex flex-wrap items-end gap-3">
                <div class="w-full max-w-xs">
                    <x-ui.select label="Filter Rombel" name="rombel" placeholder="Semua Rombel">
                        @foreach ($classrooms as $classroom)
                            <option value="{{ $classroom->id }}" @selected($selectedClassroomId === $classroom->id)>{{ $classroom->name }}</option>
                        @endforeach
                    </x-ui.select>
                </div>
                <div class="w-full max-w-xs">
                    <x-ui.input label="Cari Santri" name="q" :value="$search" placeholder="NIS, NISN, atau nama..." />
                </div>
                <x-ui.button type="submit" variant="neutral" size="sm">Terapkan Filter</x-ui.button>
                @if ($selectedClassroomId !== null || $search !== '')
                    <x-ui.button :href="route('students.index')" variant="ghost" size="sm">Reset</x-ui.button>
                @endif
            </form>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>NISN</th>
                        <th>Nama Santri</th>
                        <th>L/P</th>
                        <th>TTL</th>
                        <th>Rombel</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $enrollment)
                        @php($student = $enrollment->student)
                        <tr>
                            <td class="font-mono text-xs">{{ $student->nis }}</td>
                            <td class="font-mono text-xs">{{ $student->nisn ?? '—' }}</td>
                            <td class="font-medium">{{ $student->name }}</td>
                            <td>{{ $student->gender }}</td>
                            <td class="text-xs text-base-content/70">{{ $student->birthLabel() }}</td>
                            <td><x-ui.badge variant="neutral" size="xs">{{ $enrollment->classroom?->name ?? '—' }}</x-ui.badge></td>
                            <td>
                                <x-ui.badge variant="success" size="xs">Aktif</x-ui.badge>
                            </td>
                            <td>
                                <x-ui.dropdown :id="'aksi-santri-' . $student->id" label="Aksi" size="xs">
                                    <li><a href="{{ route('students.show', $student) }}">Lihat Detail</a></li>
                                    <li><a href="{{ route('students.edit', $student) }}">Ubah Data</a></li>
                                </x-ui.dropdown>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-sm text-base-content/60">Belum ada data santri aktif yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal id="modal-tambah-santri" title="Tambah Santri Baru" maxWidth="5xl">
            <form method="POST" action="{{ route('students.store') }}" class="space-y-4">
                @csrf

                @include('students.partials.biodata-fields', [
                    'student' => null,
                    'classrooms' => $classrooms,
                    'currentClassroomId' => $selectedClassroomId,
                    'showClassroomSelect' => true,
                ])

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button type="button" variant="ghost" onclick="document.getElementById('modal-tambah-santri').close()">Tutup</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan Santri</x-ui.button>
                </div>
            </form>
        </x-ui.modal>

        <x-ui.modal id="modal-import-santri" title="Import Data Santri via Excel">
            <form method="POST" action="{{ route('students.import') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <x-ui.alert variant="info">
                    Unduh template bergaris (.xlsx) terlebih dahulu (berisi 23 kolom biodata lengkap). Pastikan nama rombel sesuai dengan rombel aktif.
                </x-ui.alert>

                <div class="flex flex-wrap items-center justify-between gap-2 rounded-box border border-base-300 bg-base-200/40 p-3">
                    <span class="text-xs text-base-content/80">1. Unduh template santri (.xlsx):</span>
                    <x-ui.button :href="route('students.template', $selectedClassroomId ? ['rombel' => $selectedClassroomId] : [])" variant="secondary" size="xs" outline>
                        Download Template Excel
                    </x-ui.button>
                </div>

                <x-ui.input label="2. Unggah File Excel (.xlsx / .csv)" name="excel_file" type="file" accept=".xlsx,.csv" required />

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button type="button" variant="ghost" onclick="document.getElementById('modal-import-santri').close()">Tutup</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Mulai Import Excel</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts::app>
