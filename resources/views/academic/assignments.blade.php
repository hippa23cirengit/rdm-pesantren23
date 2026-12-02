<x-layouts::app title="Mengajar (Pengampu)">
    <div class="space-y-4">
        <x-ui.card title="Penugasan Guru Mengajar per Kelas" subtitle="Pilih kelas terlebih dahulu untuk menampilkan mata pelajaran dan menentukan guru pengampunya">
            <form method="GET" action="{{ route('academic.assignments') }}" class="flex flex-wrap items-end gap-3">
                <div class="w-full max-w-xs">
                    <x-ui.select label="Pilih Kelas / Rombel" name="kelas">
                        @foreach ($classrooms as $classroom)
                            <option value="{{ $classroom['name'] }}" @selected($selectedClassroom === $classroom['name'])>
                                {{ $classroom['name'] }} (Wali: {{ $classroom['homeroom'] }})
                            </option>
                        @endforeach
                    </x-ui.select>
                </div>
                <x-ui.button type="submit" variant="neutral" size="sm">Tampilkan Mapel Kelas</x-ui.button>
            </form>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Mata Pelajaran ({{ $selectedClassroom }})</th>
                        <th>Bidang Kajian</th>
                        <th>KKM</th>
                        <th>Guru Pengampu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($assignments as $row)
                        <tr>
                            <td class="font-mono text-xs">{{ $row['code'] }}</td>
                            <td class="font-medium">{{ $row['subject'] }}</td>
                            <td><x-ui.badge variant="neutral" size="xs">{{ $row['category'] }}</x-ui.badge></td>
                            <td class="font-semibold">{{ $row['kkm'] }}</td>
                            <td class="w-72">
                                <x-ui.select name="teacher_{{ $row['code'] }}" size="xs">
                                    @foreach ($teachers as $teacher)
                                        <option value="{{ $teacher }}" @selected($row['teacher'] === $teacher)>{{ $teacher }}</option>
                                    @endforeach
                                </x-ui.select>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>

            <div class="flex justify-end border-t border-base-300 pt-3">
                <x-ui.button variant="primary" size="sm">Simpan Pengampu {{ $selectedClassroom }} (Prototipe)</x-ui.button>
            </div>
        </x-ui.card>
    </div>
</x-layouts::app>
