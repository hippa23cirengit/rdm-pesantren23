<x-layouts::app title="Wali Kelas — Catatan & Rapor Kelas">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        @if ($classroom === null)
            <x-ui.card title="Catatan Wali Kelas">
                <x-ui.alert variant="warning">Belum ada rombel binaan pada periode aktif.</x-ui.alert>
            </x-ui.card>
        @else
            <x-ui.card :title="'Catatan Wali Kelas & Keputusan Kenaikan — ' . $classroom->name" subtitle="Susun catatan pembinaan dan cek kelengkapan syarat sebelum cetak rapor">
                <x-slot:actions>
                    <x-ui.button :href="route('report-cards.index', ['kelas' => $classroom->id])" variant="primary" size="sm">
                        Buka Leger & Cetak Rapor
                    </x-ui.button>
                </x-slot:actions>

                <form method="POST" action="{{ route('homeroom.notes.save') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <x-ui.input type="hidden" name="classroom_id" :value="$classroom->id" />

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
                            @forelse ($students as $row)
                                @php($sid = $row['student']->id)
                                <tr>
                                    <td class="font-medium">{{ $row['student']->name }}</td>
                                    <td>{{ $row['unfinished_count'] }} mapel</td>
                                    <td class="font-semibold">{{ $row['attitude_avg'] }}</td>
                                    <td class="min-w-72">
                                        <x-ui.textarea name="notes[{{ $sid }}]" rows="2" size="xs">{{ $row['note'] }}</x-ui.textarea>
                                    </td>
                                    <td>
                                        <div class="space-y-1">
                                            <x-ui.select name="promotion_statuses[{{ $sid }}]" size="xs">
                                                <option value="auto" @selected($row['promotion_status'] === 'auto')>
                                                    Otomatis ({{ $row['eligible'] ? 'Memenuhi' : 'Pembinaan' }})
                                                </option>
                                                <option value="promoted" @selected($row['promotion_status'] === 'promoted')>Naik / Lulus</option>
                                                <option value="retained" @selected($row['promotion_status'] === 'retained')>Perlu Pembinaan</option>
                                            </x-ui.select>
                                            @if ($row['decision'] === 'Memenuhi Syarat')
                                                <x-ui.badge variant="success" size="xs">{{ $row['decision'] }}</x-ui.badge>
                                            @else
                                                <x-ui.badge variant="warning" size="xs">{{ $row['decision'] }}</x-ui.badge>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-sm text-base-content/60">Belum ada santri aktif pada rombel ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </x-ui.table>

                    @if ($students->isNotEmpty())
                        <div class="flex justify-end border-t border-base-300 pt-3">
                            <x-ui.button type="submit" variant="primary" size="sm">Simpan Catatan Wali Kelas</x-ui.button>
                        </div>
                    @endif
                </form>
            </x-ui.card>
        @endif
    </div>
</x-layouts::app>
