<x-layouts::app title="Pindah Kelas">
    <div class="space-y-4">
        <x-ui.card title="Perpindahan Rombel Dalam Periode Berjalan" subtitle="Gunakan saat santri berpindah antar kelas dalam tingkat yang sama">
            <div class="grid gap-3 md:grid-cols-3">
                <x-ui.select label="Pilih Santri" name="student_nis" placeholder="Pilih santri aktif">
                    @foreach ($students as $student)
                        <option value="{{ $student['nis'] }}">{{ $student['name'] }} ({{ $student['classroom'] }})</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select label="Rombel Tujuan" name="target_classroom">
                    @foreach ($classrooms as $classroom)
                        <option value="{{ $classroom }}">{{ $classroom }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input label="Alasan Pindah" name="reason" placeholder="Contoh: Penyesuaian rombel" />
            </div>
            <div class="flex justify-end">
                <x-ui.button variant="primary" size="sm">Proses Pindah Kelas (Prototipe)</x-ui.button>
            </div>
        </x-ui.card>

        <x-ui.card title="Riwayat Pindah Kelas" subtitle="Catatan perpindahan rombel pada tahun pelajaran berjalan">
            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Santri</th>
                        <th>Dari Rombel</th>
                        <th>Ke Rombel</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transfers as $item)
                        <tr>
                            <td class="font-mono text-xs">{{ $item['nis'] }}</td>
                            <td class="font-medium">{{ $item['name'] }}</td>
                            <td>{{ $item['from'] }}</td>
                            <td><x-ui.badge variant="primary" size="xs">{{ $item['to'] }}</x-ui.badge></td>
                            <td>{{ $item['date'] }}</td>
                            <td class="text-xs">{{ $item['reason'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>
    </div>
</x-layouts::app>
