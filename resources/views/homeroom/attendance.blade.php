<x-layouts::app title="Wali Kelas — Absensi & Kepribadian">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        @if ($classroom === null)
            <x-ui.card title="Absensi & Kepribadian">
                <x-ui.alert variant="warning">Belum ada rombel binaan pada periode aktif.</x-ui.alert>
            </x-ui.card>
        @else
            <x-ui.card :title="'Absensi Semester & 6 Aspek Kepribadian — ' . $classroom->name" subtitle="Rekap Sakit, Izin, Alpha serta nilai kepribadian standar rapor pesantren">
                <form method="POST" action="{{ route('homeroom.attendance.save') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <x-ui.input type="hidden" name="classroom_id" :value="$classroom->id" />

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
                            @forelse ($students as $row)
                                @php($sid = $row['student']->id)
                                <tr>
                                    <td class="font-medium">{{ $row['student']->name }}</td>
                                    <td><x-ui.input name="attendances[{{ $sid }}][sick]" type="number" size="xs" :value="$row['sick']" min="0" /></td>
                                    <td><x-ui.input name="attendances[{{ $sid }}][permission]" type="number" size="xs" :value="$row['permission']" min="0" /></td>
                                    <td><x-ui.input name="attendances[{{ $sid }}][absent]" type="number" size="xs" :value="$row['absent']" min="0" /></td>
                                    <td><x-ui.input name="personalities[{{ $sid }}][ibadah]" type="number" size="xs" :value="$row['ibadah']" min="0" max="100" /></td>
                                    <td><x-ui.input name="personalities[{{ $sid }}][akhlaq]" type="number" size="xs" :value="$row['akhlaq']" min="0" max="100" /></td>
                                    <td><x-ui.input name="personalities[{{ $sid }}][kerajinan]" type="number" size="xs" :value="$row['kerajinan']" min="0" max="100" /></td>
                                    <td><x-ui.input name="personalities[{{ $sid }}][kedisiplinan]" type="number" size="xs" :value="$row['kedisiplinan']" min="0" max="100" /></td>
                                    <td><x-ui.input name="personalities[{{ $sid }}][kerapihan]" type="number" size="xs" :value="$row['kerapihan']" min="0" max="100" /></td>
                                    <td><x-ui.input name="personalities[{{ $sid }}][kebersihan]" type="number" size="xs" :value="$row['kebersihan']" min="0" max="100" /></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-sm text-base-content/60">Belum ada santri aktif pada rombel ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </x-ui.table>

                    @if ($students->isNotEmpty())
                        <div class="flex justify-end border-t border-base-300 pt-3">
                            <x-ui.button type="submit" variant="primary" size="sm">Simpan Absensi & Kepribadian</x-ui.button>
                        </div>
                    @endif
                </form>
            </x-ui.card>
        @endif
    </div>
</x-layouts::app>
