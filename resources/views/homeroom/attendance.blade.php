<x-layouts::app title="Wali Kelas — Absensi & Kepribadian">
    <div class="space-y-4">
        <x-ui.card title="Absensi Semester & 6 Aspek Kepribadian — {{ $classroom }}" subtitle="Rekap Sakit, Izin, Alpha serta nilai kepribadian standar rapor pesantren">
            <x-slot:actions>
                <x-ui.button variant="primary" size="sm">Simpan Absensi &amp; Kepribadian (Prototipe)</x-ui.button>
            </x-slot:actions>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Nama Santri</th>
                        <th class="w-16">Sakit</th>
                        <th class="w-16">Izin</th>
                        <th class="w-16">Alpha</th>
                        <th class="w-20">Ibadah</th>
                        <th class="w-20">Akhlaq</th>
                        <th class="w-20">Kerajinan</th>
                        <th class="w-20">Disiplin</th>
                        <th class="w-20">Rapih</th>
                        <th class="w-20">Bersih</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td class="font-medium">{{ $student['name'] }}</td>
                            <td><x-ui.input type="number" size="xs" :value="$student['sick']" min="0" /></td>
                            <td><x-ui.input type="number" size="xs" :value="$student['permission']" min="0" /></td>
                            <td><x-ui.input type="number" size="xs" :value="$student['absent']" min="0" /></td>
                            <td><x-ui.input type="number" size="xs" :value="$student['ibadah']" min="0" max="100" /></td>
                            <td><x-ui.input type="number" size="xs" :value="$student['akhlaq']" min="0" max="100" /></td>
                            <td><x-ui.input type="number" size="xs" :value="$student['kerajinan']" min="0" max="100" /></td>
                            <td><x-ui.input type="number" size="xs" :value="$student['kedisiplinan']" min="0" max="100" /></td>
                            <td><x-ui.input type="number" size="xs" :value="$student['kerapihan']" min="0" max="100" /></td>
                            <td><x-ui.input type="number" size="xs" :value="$student['kebersihan']" min="0" max="100" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>
    </div>
</x-layouts::app>
