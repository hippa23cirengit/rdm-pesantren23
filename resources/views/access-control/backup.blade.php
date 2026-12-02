<x-layouts::app title="Backup & Restore">
    <div class="space-y-4">
        <div class="grid gap-4 lg:grid-cols-3">
            <x-ui.card title="Buat Cadangan Data (.rdm)" subtitle="Simpan salinan nilai dan konfigurasi sebelum perubahan besar" class="lg:col-span-2">
                <x-slot:actions>
                    <x-ui.button variant="primary" size="sm">Buat Backup Sekarang (Prototipe)</x-ui.button>
                </x-slot:actions>

                <x-ui.table zebra>
                    <thead>
                        <tr>
                            <th>Nama File Cadangan</th>
                            <th>Waktu Dibuat</th>
                            <th>Ukuran</th>
                            <th>Dibuat Oleh</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($archives as $archive)
                            <tr>
                                <td class="font-mono text-xs">{{ $archive['filename'] }}</td>
                                <td class="text-xs">{{ $archive['created_at'] }}</td>
                                <td class="text-xs">{{ $archive['size'] }}</td>
                                <td class="text-xs">{{ $archive['creator'] }}</td>
                                <td>
                                    <x-ui.button variant="secondary" size="xs" outline>Unduh</x-ui.button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-ui.table>
            </x-ui.card>

            <x-ui.card title="Restore Data" subtitle="Unggah file .rdm hasil unduhan untuk memulihkan data">
                <div class="space-y-3">
                    <x-ui.input label="Pilih File Cadangan (.rdm)" name="backup_file" type="file" />
                    <x-ui.alert variant="warning">
                        Fitur backup &amp; restore akan diaktifkan penuh pada tahap stabilisasi setelah skema database seluruh modul final.
                    </x-ui.alert>
                    <x-ui.button variant="error" size="sm" outline class="w-full">Pulihkan Data (Prototipe)</x-ui.button>
                </div>
            </x-ui.card>
        </div>
    </div>
</x-layouts::app>
