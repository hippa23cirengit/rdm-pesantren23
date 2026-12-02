<x-layouts::app title="Wali Kelas — Prestasi Santri">
    <div class="space-y-4">
        <x-ui.card title="Catatan Prestasi Santri — {{ $classroom }}" subtitle="Prestasi akademik dan non-akademik yang ditampilkan di lembar rapor">
            <x-slot:actions>
                <x-ui.button variant="primary" size="sm" onclick="document.getElementById('modal-tambah-prestasi').showModal()">
                    Tambah Prestasi
                </x-ui.button>
            </x-slot:actions>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Santri</th>
                        <th>Jenis</th>
                        <th>Keterangan Prestasi</th>
                        <th>Tahun</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($achievements as $achievement)
                        <tr>
                            <td class="font-mono text-xs">{{ $achievement['nis'] }}</td>
                            <td class="font-medium">{{ $achievement['name'] }}</td>
                            <td><x-ui.badge variant="accent" size="xs">{{ $achievement['type'] }}</x-ui.badge></td>
                            <td>{{ $achievement['title'] }}</td>
                            <td>{{ $achievement['year'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal id="modal-tambah-prestasi" title="Tambah Prestasi Santri (Prototipe)">
            <div class="space-y-3">
                <x-ui.select label="Pilih Santri" name="student_nis">
                    @foreach ($students as $student)
                        <option value="{{ $student['nis'] }}">{{ $student['name'] }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select label="Jenis Prestasi" name="type">
                    <option value="Akademik">Akademik</option>
                    <option value="Non-Akademik">Non-Akademik / Tahfidz / Lomba</option>
                </x-ui.select>
                <x-ui.textarea label="Keterangan Prestasi" name="title" rows="2" placeholder="Contoh: Juara 1 MHQ Tingkat Kabupaten" />
            </div>
            <x-slot:actions>
                <x-ui.button variant="ghost" onclick="document.getElementById('modal-tambah-prestasi').close()">Tutup</x-ui.button>
                <x-ui.button variant="primary" onclick="document.getElementById('modal-tambah-prestasi').close()">Simpan (Prototipe)</x-ui.button>
            </x-slot:actions>
        </x-ui.modal>
    </div>
</x-layouts::app>
