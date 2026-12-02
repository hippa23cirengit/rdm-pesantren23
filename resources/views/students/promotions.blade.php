<x-layouts::app title="Naik Kelas">
    <div class="space-y-4">
        <x-ui.card title="Proses Kenaikan Kelas & Kelulusan Massal" subtitle="Santri VII/VIII naik ke tingkat berikutnya; santri kelas IX otomatis masuk ke Alumni">
            <div class="grid gap-3 md:grid-cols-3">
                <x-ui.select label="Rombel Asal" name="source_classroom">
                    <option value="VII A">VII A (Naik ke VIII)</option>
                    <option value="VIII A">VIII A (Naik ke IX)</option>
                    <option value="IX A">IX A (Lulus ke Alumni)</option>
                </x-ui.select>
                <x-ui.select label="Tujuan Tahun Pelajaran" name="target_period">
                    <option value="2026/2027">2026/2027 • Ganjil</option>
                </x-ui.select>
                <x-ui.select label="Rombel Tujuan / Status" name="target_classroom">
                    <option value="VIII A">VIII A</option>
                    <option value="IX A">IX A</option>
                    <option value="ALUMNI">Lulus (Pindah ke Alumni)</option>
                </x-ui.select>
            </div>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Pilih</th>
                        <th>NIS</th>
                        <th>Nama Santri</th>
                        <th>Rombel Saat Ini</th>
                        <th>Keputusan Wali Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td><x-ui.checkbox name="selected[]" :value="$student['nis']" checked /></td>
                            <td class="font-mono text-xs">{{ $student['nis'] }}</td>
                            <td class="font-medium">{{ $student['name'] }}</td>
                            <td>{{ $student['classroom'] }}</td>
                            <td><x-ui.badge variant="success" size="xs">Naik / Lulus</x-ui.badge></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>

            <div class="flex justify-end">
                <x-ui.button variant="primary" size="sm">Proses Kenaikan Massal (Prototipe)</x-ui.button>
            </div>
        </x-ui.card>
    </div>
</x-layouts::app>
