<x-layouts::app title="Tugas Tambahan — Ekstrakurikuler">
    <div class="space-y-4">
        <x-ui.card title="Penilaian Pembina Ekstrakurikuler — Pramuka" subtitle="Input nilai dan predikat peserta kegiatan ekstrakurikuler yang Anda bina">
            <x-slot:actions>
                <x-ui.button variant="primary" size="sm">Simpan Nilai Ekskul (Prototipe)</x-ui.button>
            </x-slot:actions>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Santri</th>
                        <th>Rombel</th>
                        <th class="w-28">Nilai Angka</th>
                        <th class="w-40">Predikat</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($extracurricular_members as $member)
                        <tr>
                            <td class="font-mono text-xs">{{ $member['nis'] }}</td>
                            <td class="font-medium">{{ $member['name'] }}</td>
                            <td><x-ui.badge variant="neutral" size="xs">{{ $member['classroom'] }}</x-ui.badge></td>
                            <td><x-ui.input type="number" size="xs" :value="$member['score']" min="0" max="100" /></td>
                            <td>
                                <x-ui.select name="predicate_{{ $member['nis'] }}" size="xs">
                                    <option value="Sangat Baik" @selected($member['predicate'] === 'Sangat Baik')>Sangat Baik</option>
                                    <option value="Baik" @selected($member['predicate'] === 'Baik')>Baik</option>
                                    <option value="Cukup" @selected($member['predicate'] === 'Cukup')>Cukup</option>
                                </x-ui.select>
                            </td>
                            <td class="text-xs text-base-content/70">{{ $member['note'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>
    </div>
</x-layouts::app>
