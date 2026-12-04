<x-layouts::app title="Backup & Restore">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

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
                                <td class="font-mono text-xs">{{ $archive['filename'] }}</td>
                                <td class="text-xs">{{ $archive['created_at'] }}</td>
                                <td class="text-xs">{{ $archive['size'] }}</td>
                                <td class="text-xs">{{ $archive['creator'] }}</td>
                                <td>
                                    <x-ui.button :href="route('access-control.backup.download', $archive['filename'])" variant="secondary" size="xs" outline>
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
                <form method="POST" action="{{ route('access-control.backup.restore') }}" enctype="multipart/form-data" class="space-y-3" onsubmit="return confirm('Pulihkan data dari file cadangan? Data akademik, santri, dan nilai saat ini akan ditimpa.')">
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
