<x-layouts::app title="Input Nilai Mapel">
    <div class="space-y-4">
        @include('grading.partials.context-tabs', ['section' => $activeTab])

        @if ($activeTab === 'beranda')
            <x-ui.card title="Ringkasan Kelas Mengajar — {{ $activeAssignment['subject'] }} ({{ $activeAssignment['classroom'] }})" subtitle="Informasi penugasan guru pada rombel terpilih">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <p class="text-xs text-base-content/60">Mata Pelajaran</p>
                        <p class="text-sm font-semibold">{{ $activeAssignment['subject'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">Rombel</p>
                        <p class="text-sm font-semibold">{{ $activeAssignment['classroom'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">Jumlah Jam per Minggu</p>
                        <p class="text-sm font-medium">{{ $activeAssignment['hours_per_week'] }} JP</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">Status Nilai</p>
                        <p class="text-sm font-medium">{{ $activeAssignment['status'] }}</p>
                    </div>
                </div>

                <div class="border-t border-base-300 pt-3">
                    <p class="mb-2 text-xs text-base-content/60">Konfigurasi Bobot Aktif</p>
                    <p class="text-sm">
                        Sumatif / Harian: <strong>{{ $activeAssignment['weights']['sumatif_percent'] }}%</strong> •
                        PTS: <strong>{{ $activeAssignment['weights']['pts_percent'] }}%</strong> •
                        PAS / SAS: <strong>{{ $activeAssignment['weights']['sas_percent'] }}%</strong>
                    </p>
                </div>
            </x-ui.card>
        @else
            <x-ui.card title="Penilaian {{ $activeAssignment['subject'] }} — {{ $activeAssignment['classroom'] }}" subtitle="Bobot aktif: Sumatif {{ $activeAssignment['weights']['sumatif_percent'] }}% • PTS {{ $activeAssignment['weights']['pts_percent'] }}% • PAS/SAS {{ $activeAssignment['weights']['sas_percent'] }}%">
                <x-slot:actions>
                    <x-ui.button :href="route('grading.sumatif', ['mapel' => $activeAssignment['code'], 'kelas' => $activeAssignment['classroom']])" variant="primary" size="sm">
                        Sumatif (Harian)
                    </x-ui.button>
                    <x-ui.button :href="route('grading.sas', ['mapel' => $activeAssignment['code'], 'kelas' => $activeAssignment['classroom']])" variant="secondary" size="sm" outline>
                        PAS / SAS
                    </x-ui.button>
                    <x-ui.button variant="success" size="sm" onclick="document.getElementById('modal-kirim-nilai').showModal()">
                        Kirim Nilai
                    </x-ui.button>
                </x-slot:actions>

                <x-ui.table zebra pinRows>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS / NISN</th>
                            <th>Nama Santri</th>
                            <th>Rerata Sumatif</th>
                            <th>PAS / SAS</th>
                            <th>Nilai Rapor</th>
                            <th>Predikat</th>
                            <th>Ketuntasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr>
                                <td>{{ $row['no'] }}</td>
                                <td class="font-mono text-xs">{{ $row['nis'] }} / {{ $row['nisn'] }}</td>
                                <td class="font-medium">{{ $row['name'] }}</td>
                                <td>{{ $row['rph'] }}</td>
                                <td>{{ $row['pas'] }}</td>
                                <td class="font-bold text-primary">{{ $row['hpa'] }}</td>
                                <td><x-ui.badge variant="neutral" size="xs">{{ $row['predicate'] }}</x-ui.badge></td>
                                <td>
                                    @if ($row['passed'])
                                        <x-ui.badge variant="success" size="xs">Tuntas</x-ui.badge>
                                    @else
                                        <x-ui.badge variant="error" size="xs">Belum Tuntas</x-ui.badge>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-ui.table>
            </x-ui.card>

            <x-ui.modal id="modal-kirim-nilai" title="Konfirmasi Kirim & Kunci Nilai">
                <p class="text-sm text-base-content/80">
                    Setelah dikirim, nilai mata pelajaran <strong>{{ $activeAssignment['subject'] }}</strong> untuk rombel <strong>{{ $activeAssignment['classroom'] }}</strong> akan berstatus terkirim dan langsung terbaca oleh Wali Kelas.
                </p>
                <x-slot:actions>
                    <x-ui.button variant="ghost" onclick="document.getElementById('modal-kirim-nilai').close()">Batal</x-ui.button>
                    <x-ui.button variant="success" onclick="document.getElementById('modal-kirim-nilai').close()">Ya, Kirim Nilai (Prototipe)</x-ui.button>
                </x-slot:actions>
            </x-ui.modal>
        @endif
    </div>
</x-layouts::app>
