<x-layouts::app title="Wali Kelas — Absensi Santri (SIA)">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        @if ($classroom === null)
            <x-ui.card title="Absensi Santri (SIA)" icon="fact_check">
                <x-ui.alert variant="warning">Belum ada rombel binaan pada periode aktif.</x-ui.alert>
            </x-ui.card>
        @else
            <x-ui.card :title="'Absensi Semester (SIA) — ' . $classroom->name" subtitle="Rekap jumlah hari Sakit, Izin, dan Alpha santri dalam satu semester" icon="fact_check">
                <form method="POST" action="{{ route('homeroom.attendance.save') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <x-ui.input type="hidden" name="classroom_id" :value="$classroom->id" />

                    <x-ui.table zebra>
                        <thead>
                            <tr>
                                <th>NIS</th>
                                <th>Nama Santri</th>
                                <th class="w-28">Sakit (S)</th>
                                <th class="w-28">Izin (I)</th>
                                <th class="w-28">Alpha (A)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $row)
                                @php($sid = $row['student']->id)
                                <tr>
                                    <td class="font-mono text-xs tabular-nums">{{ $row['student']->nis }}</td>
                                    <td class="font-medium">{{ $row['student']->name }}</td>
                                    <td><x-ui.input name="attendances[{{ $sid }}][sick]" type="number" size="xs" :value="$row['sick']" min="0" /></td>
                                    <td><x-ui.input name="attendances[{{ $sid }}][permission]" type="number" size="xs" :value="$row['permission']" min="0" /></td>
                                    <td><x-ui.input name="attendances[{{ $sid }}][absent]" type="number" size="xs" :value="$row['absent']" min="0" /></td>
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
                            <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan Absensi (SIA)</x-ui.button>
                        </div>
                    @endif
                </form>
            </x-ui.card>
        @endif
    </div>
</x-layouts::app>
