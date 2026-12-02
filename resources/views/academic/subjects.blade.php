<x-layouts::app title="Mata Pelajaran & KKM">
    <div class="space-y-4">
        <x-ui.card title="Daftar Mata Pelajaran & KKM" subtitle="Tanpa pemisahan Kurmer/K13; langsung dikelompokkan per bidang kajian pesantren">
            <x-slot:actions>
                <x-ui.button variant="primary" size="sm" onclick="document.getElementById('modal-tambah-mapel').showModal()">
                    Tambah Mata Pelajaran
                </x-ui.button>
            </x-slot:actions>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Mata Pelajaran</th>
                        <th>Bidang Kajian</th>
                        <th>Tingkat</th>
                        <th>KKM</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subjects as $subject)
                        <tr>
                            <td class="font-mono text-xs">{{ $subject['code'] }}</td>
                            <td class="font-medium">{{ $subject['name'] }}</td>
                            <td><x-ui.badge variant="neutral" size="xs">{{ $subject['category'] }}</x-ui.badge></td>
                            <td>Kelas {{ $subject['grade'] }}</td>
                            <td class="font-bold text-primary">{{ $subject['kkm'] }}</td>
                            <td>
                                <x-ui.button variant="ghost" size="xs">Ubah</x-ui.button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal id="modal-tambah-mapel" title="Tambah Mata Pelajaran & KKM (Prototipe)">
            <div class="space-y-3">
                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.input label="Kode Mapel" name="code" placeholder="Contoh: FQH-7" required />
                    <x-ui.input label="KKM" name="kkm" type="number" value="75" required />
                </div>
                <x-ui.input label="Nama Mata Pelajaran" name="name" placeholder="Contoh: Fiqih" required />
                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.select label="Bidang Kajian" name="category" required>
                        <option value="syariah">Al-Ulum Asy-Syar'iyyah</option>
                        <option value="insaniyah">Al-Ulum Al-Insaniyah</option>
                        <option value="kauniyah">Al-Ulum Al-Kauniyah</option>
                        <option value="unggulan">Program Unggulan</option>
                    </x-ui.select>
                    <x-ui.select label="Tingkat" name="grade" required>
                        <option value="VII">Kelas VII</option>
                        <option value="VIII">Kelas VIII</option>
                        <option value="IX">Kelas IX</option>
                    </x-ui.select>
                </div>
            </div>
            <x-slot:actions>
                <x-ui.button variant="ghost" onclick="document.getElementById('modal-tambah-mapel').close()">Tutup</x-ui.button>
                <x-ui.button variant="primary" onclick="document.getElementById('modal-tambah-mapel').close()">Simpan (Prototipe)</x-ui.button>
            </x-slot:actions>
        </x-ui.modal>
    </div>
</x-layouts::app>
