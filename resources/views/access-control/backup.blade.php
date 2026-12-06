<x-layouts::app title="Backup & Restore">
    <div class="space-y-4">
        <div class="grid gap-4 lg:grid-cols-3">
            <x-ui.card title="Buat Cadangan Data (.rdm)" subtitle="Simpan salinan nilai dan konfigurasi sebelum perubahan besar" icon="database" class="lg:col-span-2">
                <x-slot:actions>
                    <form method="POST" action="{{ route('access-control.backup.store') }}">
                        @csrf
                        <x-ui.button type="submit" variant="primary" size="sm" icon="download">Buat Backup Sekarang</x-ui.button>
                    </form>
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
                        @forelse ($archives as $archive)
                            <tr>
                                <td class="font-mono text-xs">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span>{{ $archive['filename'] }}</span>
                                        @if ($archive['is_latest'] ?? false)
                                            <x-ui.badge variant="success" size="xs">Terbaru</x-ui.badge>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-xs whitespace-nowrap">{{ $archive['created_at'] }}</td>
                                <td class="text-xs">{{ $archive['size'] }}</td>
                                <td class="text-xs">{{ $archive['creator'] }}</td>
                                <td>
                                    <x-ui.button
                                        :href="route('access-control.backup.download', $archive['filename'])"
                                        :variant="($archive['is_latest'] ?? false) ? 'primary' : 'secondary'"
                                        size="xs"
                                        :outline="! ($archive['is_latest'] ?? false)"
                                    >
                                        Unduh
                                    </x-ui.button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-sm text-base-content/60">Belum ada arsip cadangan `.rdm` yang dibuat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-ui.table>
            </x-ui.card>

            <x-ui.card title="Restore Data" subtitle="Unggah file .rdm hasil unduhan untuk memulihkan data" icon="upload">
                <form
                method="POST"
                action="{{ route('access-control.backup.restore') }}"
                enctype="multipart/form-data"
                class="space-y-3"
                data-confirm="Pulihkan data dari file cadangan? Data akademik, santri, dan nilai saat ini akan ditimpa."
                data-confirm-title="Pulihkan Data Cadangan"
                data-confirm-label="Ya, Pulihkan"
                data-confirm-variant="warning"
            >
                    @csrf
                    <x-ui.input label="Pilih File Cadangan (.rdm)" name="backup_file" type="file" accept=".rdm,.json" required />
                    <x-ui.alert variant="warning">
                        Proses restore akan menggantikan seluruh data madrasah, santri, nilai, dan catatan wali kelas sesuai isi file cadangan.
                    </x-ui.alert>
                    <x-ui.button type="submit" variant="error" size="sm" outline class="w-full">Pulihkan Data</x-ui.button>
                </form>
            </x-ui.card>
        </div>
    </div>
</x-layouts::app>
