<x-layouts::app title="Nilai Sumatif / Harian">
    <div class="space-y-4">
        @include('grading.partials.context-tabs', ['section' => 'penilaian'])

        <x-ui.card title="Nilai Sumatif / Harian — {{ $activeAssignment['subject'] }} ({{ $activeAssignment['classroom'] }})" subtitle="Input nilai per lingkup materi / ulangan harian sebelum dirata-rata menjadi RPH">
            <x-slot:actions>
                <x-ui.button :href="route('grading.index', ['mapel' => $activeAssignment['code'], 'kelas' => $activeAssignment['classroom']])" variant="ghost" size="sm">
                    Kembali
                </x-ui.button>
                <x-ui.button variant="primary" size="sm" onclick="document.getElementById('modal-tambah-nh').showModal()">
                    + Tambah Nilai Harian
                </x-ui.button>
                <x-ui.button variant="secondary" size="sm" outline>Upload Excel (Segera)</x-ui.button>
                <x-ui.button variant="secondary" size="sm" outline>Export Excel (Segera)</x-ui.button>
            </x-slot:actions>

            <x-ui.table zebra pinRows>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama Santri</th>
                        <th>L/P</th>
                        <th class="w-24">NH 1</th>
                        <th class="w-24">NH 2</th>
                        <th class="w-24">NH 3</th>
                        <th>Rerata (RPH)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $row['no'] }}</td>
                            <td class="font-mono text-xs">{{ $row['nisn'] }}</td>
                            <td class="font-medium">{{ $row['name'] }}</td>
                            <td>{{ $row['gender'] }}</td>
                            <td><x-ui.input type="number" size="xs" :value="$row['nh1']" min="0" max="100" /></td>
                            <td><x-ui.input type="number" size="xs" :value="$row['nh2']" min="0" max="100" /></td>
                            <td><x-ui.input type="number" size="xs" :value="$row['nh3']" min="0" max="100" /></td>
                            <td class="font-bold text-primary">{{ $row['rph'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal id="modal-tambah-nh" title="Tambah Kolom Nilai Harian / Sumatif (Prototipe)">
            <div class="space-y-3">
                <x-ui.input label="Judul Penilaian / Materi" name="title" placeholder="Contoh: Sumatif 4 - Bab Thaharah" required />
                <x-ui.input label="Nilai Awal Default (Opsional)" name="default_score" type="number" value="0" min="0" max="100" />
            </div>
            <x-slot:actions>
                <x-ui.button variant="ghost" onclick="document.getElementById('modal-tambah-nh').close()">Tutup</x-ui.button>
                <x-ui.button variant="primary" onclick="document.getElementById('modal-tambah-nh').close()">Buat Kolom (Prototipe)</x-ui.button>
            </x-slot:actions>
        </x-ui.modal>
    </div>
</x-layouts::app>
