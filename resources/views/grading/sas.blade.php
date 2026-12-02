<x-layouts::app title="Nilai PAS / SAS">
    <div class="space-y-4">
        @include('grading.partials.context-tabs', ['section' => 'penilaian'])

        <x-ui.card title="Nilai PAS / SAS — {{ $activeAssignment['subject'] }} ({{ $activeAssignment['classroom'] }})" subtitle="Input nilai ujian akhir semester untuk seluruh santri pada kelas terpilih">
            <x-slot:actions>
                <x-ui.button :href="route('grading.index', ['mapel' => $activeAssignment['code'], 'kelas' => $activeAssignment['classroom']])" variant="ghost" size="sm">
                    Kembali
                </x-ui.button>
                <x-ui.button variant="primary" size="sm">Simpan Nilai (Prototipe)</x-ui.button>
                <x-ui.button variant="secondary" size="sm" outline>Upload Excel (Segera)</x-ui.button>
                <x-ui.button variant="secondary" size="sm" outline>Export Excel (Segera)</x-ui.button>
            </x-slot:actions>

            <div class="flex flex-wrap items-end gap-3 rounded-box border border-base-300 bg-base-200/40 p-3">
                <div class="w-48">
                    <x-ui.input label="Isi Nilai Massal (Opsional)" name="bulk_pas" type="number" value="0" min="0" max="100" />
                </div>
                <x-ui.button variant="neutral" size="sm">Terapkan ke Semua</x-ui.button>
            </div>

            <x-ui.table zebra pinRows>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama Santri</th>
                        <th>L/P</th>
                        <th class="w-40">Nilai PAS / SAS</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $row['no'] }}</td>
                            <td class="font-mono text-xs">{{ $row['nisn'] }}</td>
                            <td class="font-medium">{{ $row['name'] }}</td>
                            <td>{{ $row['gender'] }}</td>
                            <td><x-ui.input type="number" size="xs" :value="$row['pas']" min="0" max="100" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>
    </div>
</x-layouts::app>
