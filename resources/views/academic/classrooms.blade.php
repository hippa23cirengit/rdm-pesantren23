<x-layouts::app title="Kelas / Rombel">
    <div class="space-y-4">
        <x-ui.card title="Daftar Rombongan Belajar & Wali Kelas" subtitle="Pengaturan rombel aktif tanpa pilihan kurikulum tambahan">
            <x-slot:actions>
                <x-ui.button variant="primary" size="sm" onclick="document.getElementById('modal-tambah-kelas').showModal()">
                    Tambah Rombel
                </x-ui.button>
            </x-slot:actions>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Nama Rombel</th>
                        <th>Tingkat</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Santri</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($classrooms as $classroom)
                        <tr>
                            <td class="font-semibold">{{ $classroom['name'] }}</td>
                            <td>Kelas {{ $classroom['grade'] }}</td>
                            <td>{{ $classroom['homeroom'] }}</td>
                            <td>{{ $classroom['student_count'] }} santri</td>
                            <td>
                                <x-ui.button variant="ghost" size="xs">Ubah Wali Kelas</x-ui.button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal id="modal-tambah-kelas" title="Tambah Rombel Baru (Prototipe)">
            <div class="space-y-3">
                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.select label="Tingkat" name="grade" required>
                        <option value="VII">Kelas VII</option>
                        <option value="VIII">Kelas VIII</option>
                        <option value="IX">Kelas IX</option>
                    </x-ui.select>
                    <x-ui.input label="Nama Rombel" name="name" placeholder="Contoh: VII B" required />
                </div>
                <x-ui.select label="Wali Kelas" name="homeroom_teacher_id" placeholder="Pilih wali kelas">
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher }}">{{ $teacher }}</option>
                    @endforeach
                </x-ui.select>
            </div>
            <x-slot:actions>
                <x-ui.button variant="ghost" onclick="document.getElementById('modal-tambah-kelas').close()">Tutup</x-ui.button>
                <x-ui.button variant="primary" onclick="document.getElementById('modal-tambah-kelas').close()">Simpan (Prototipe)</x-ui.button>
            </x-slot:actions>
        </x-ui.modal>
    </div>
</x-layouts::app>
