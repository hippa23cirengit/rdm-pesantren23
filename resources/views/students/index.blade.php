<x-layouts::app title="Data Santri">
    <div class="space-y-4">
        <x-ui.card title="Daftar Santri Aktif & Riwayat Mutasi" subtitle="Input manual dan penempatan kelas santri tanpa akun login santri di fase awal">
            <x-slot:actions>
                <x-ui.button :href="route('students.alumni')" variant="secondary" size="sm" outline>
                    Alumni &amp; Mutasi
                </x-ui.button>
                <x-ui.button variant="primary" size="sm" onclick="document.getElementById('modal-tambah-santri').showModal()">
                    Tambah Santri
                </x-ui.button>
            </x-slot:actions>

            <form method="GET" action="{{ route('students.index') }}" class="flex flex-wrap items-end gap-3">
                <div class="w-full max-w-xs">
                    <x-ui.select label="Filter Rombel" name="rombel" placeholder="Semua Rombel">
                        @foreach ($classrooms as $classroom)
                            <option value="{{ $classroom }}" @selected($selectedClassroom === $classroom)>{{ $classroom }}</option>
                        @endforeach
                    </x-ui.select>
                </div>
                <x-ui.button type="submit" variant="neutral" size="sm">Terapkan Filter</x-ui.button>
                @if ($selectedClassroom !== '')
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
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td class="font-mono text-xs">{{ $student['nis'] }}</td>
                            <td class="font-mono text-xs">{{ $student['nisn'] }}</td>
                            <td class="font-medium">{{ $student['name'] }}</td>
                            <td>{{ $student['gender'] }}</td>
                            <td class="text-xs text-base-content/70">{{ $student['birth'] }}</td>
                            <td><x-ui.badge variant="neutral" size="xs">{{ $student['classroom'] }}</x-ui.badge></td>
                            <td>
                                @if ($student['status'] === 'Aktif')
                                    <x-ui.badge variant="success" size="xs">Aktif</x-ui.badge>
                                @else
                                    <x-ui.badge variant="error" size="xs">Keluar</x-ui.badge>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal id="modal-tambah-santri" title="Tambah Santri Baru (Prototipe)">
            <div class="space-y-3">
                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.input label="NIS" name="nis" placeholder="Contoh: 2025009" required />
                    <x-ui.input label="NISN" name="nisn" placeholder="10 digit NISN" />
                </div>
                <x-ui.input label="Nama Lengkap Santri" name="name" placeholder="Nama lengkap sesuai akta" required />
                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.select label="Jenis Kelamin" name="gender" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </x-ui.select>
                    <x-ui.select label="Rombel Penempatan" name="classroom" required>
                        @foreach ($classrooms as $classroom)
                            <option value="{{ $classroom }}">{{ $classroom }}</option>
                        @endforeach
                    </x-ui.select>
                </div>
            </div>
            <x-slot:actions>
                <x-ui.button variant="ghost" onclick="document.getElementById('modal-tambah-santri').close()">Tutup</x-ui.button>
                <x-ui.button variant="primary" onclick="document.getElementById('modal-tambah-santri').close()">Simpan (Prototipe)</x-ui.button>
            </x-slot:actions>
        </x-ui.modal>
    </div>
</x-layouts::app>
