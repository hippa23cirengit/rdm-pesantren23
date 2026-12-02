<x-layouts::app title="Ekstrakurikuler">
    <div class="space-y-4">
        <x-ui.card title="Master Kegiatan Ekstrakurikuler" subtitle="Daftar kegiatan ekstrakurikuler yang dipilih saat pengisian rapor wali kelas">
            <x-slot:actions>
                <x-ui.button variant="primary" size="sm" onclick="document.getElementById('modal-tambah-ekskul').showModal()">
                    Tambah Ekstrakurikuler
                </x-ui.button>
            </x-slot:actions>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Nama Ekstrakurikuler</th>
                        <th>Pembina / Koordinator</th>
                        <th>Jadwal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($extracurriculars_master as $item)
                        <tr>
                            <td class="font-medium">{{ $item['name'] }}</td>
                            <td>{{ $item['coordinator'] }}</td>
                            <td class="text-xs text-base-content/70">{{ $item['schedule'] }}</td>
                            <td>
                                <x-ui.button variant="ghost" size="xs">Ubah</x-ui.button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal id="modal-tambah-ekskul" title="Tambah Ekstrakurikuler (Prototipe)">
            <div class="space-y-3">
                <x-ui.input label="Nama Kegiatan" name="name" placeholder="Contoh: Marawis / Kaligrafi" required />
                <x-ui.input label="Pembina / Koordinator" name="coordinator" placeholder="Nama ustadz/ustadzah pembina" />
                <x-ui.input label="Jadwal Latihan" name="schedule" placeholder="Contoh: Kamis, 15.00 WIB" />
            </div>
            <x-slot:actions>
                <x-ui.button variant="ghost" onclick="document.getElementById('modal-tambah-ekskul').close()">Tutup</x-ui.button>
                <x-ui.button variant="primary" onclick="document.getElementById('modal-tambah-ekskul').close()">Simpan (Prototipe)</x-ui.button>
            </x-slot:actions>
        </x-ui.modal>
    </div>
</x-layouts::app>
