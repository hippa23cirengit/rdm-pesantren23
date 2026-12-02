<x-layouts::app title="Wali Kelas — Catatan & Rapor Kelas">
    <div class="space-y-4">
        <x-ui.card title="Catatan Wali Kelas & Keputusan Kenaikan — {{ $classroom }}" subtitle="Susun catatan pembinaan dan cek kelengkapan syarat sebelum cetak rapor">
            <x-slot:actions>
                <x-ui.button :href="route('report-cards.index')" variant="primary" size="sm">
                    Buka Leger &amp; Cetak Rapor
                </x-ui.button>
            </x-slot:actions>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Nama Santri</th>
                        <th>Belum Tuntas</th>
                        <th>Rata Sikap</th>
                        <th>Catatan Wali Kelas</th>
                        <th>Status Kenaikan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td class="font-medium">{{ $student['name'] }}</td>
                            <td>{{ $student['unfinished_count'] }} mapel</td>
                            <td class="font-semibold">{{ $student['attitude_avg'] }}</td>
                            <td class="min-w-72">
                                <x-ui.textarea name="note_{{ $student['nis'] }}" rows="2" size="xs">{{ $student['note'] }}</x-ui.textarea>
                            </td>
                            <td>
                                @if ($student['decision'] === 'Memenuhi Syarat')
                                    <x-ui.badge variant="success" size="xs">{{ $student['decision'] }}</x-ui.badge>
                                @else
                                    <x-ui.badge variant="warning" size="xs">{{ $student['decision'] }}</x-ui.badge>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>

            <div class="flex justify-end">
                <x-ui.button variant="primary" size="sm">Simpan Catatan Wali Kelas (Prototipe)</x-ui.button>
            </div>
        </x-ui.card>
    </div>
</x-layouts::app>
