<x-layouts::app title="Mengajar (Pengampu)">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Penugasan Guru Mengajar per Kelas" subtitle="Pilih kelas terlebih dahulu untuk menampilkan mata pelajaran dan menentukan guru pengampunya">
            <form method="GET" action="{{ route('academic.assignments') }}" class="flex flex-wrap items-end gap-3">
                <div class="w-full max-w-xs">
                    <x-ui.select label="Pilih Kelas / Rombel" name="kelas">
                        @foreach ($classrooms as $classroom)
                            <option value="{{ $classroom->id }}" @selected($selectedClassroom?->id === $classroom->id)>
                                {{ $classroom->name }} (Wali: {{ $classroom->homeroomTeacher?->name ?? 'Belum ada' }})
                            </option>
                        @endforeach
                    </x-ui.select>
                </div>
                <x-ui.button type="submit" variant="neutral" size="sm">Tampilkan Mapel Kelas</x-ui.button>
            </form>

            @if ($selectedClassroom !== null)
                <form method="POST" action="{{ route('academic.assignments.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <x-ui.input type="hidden" name="classroom_id" :value="$selectedClassroom->id" />

                    <x-ui.table zebra>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Mata Pelajaran ({{ $selectedClassroom->name }})</th>
                                <th>Kelompok</th>
                                <th>KKM</th>
                                <th>Guru Pengampu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($assignmentRows as $row)
                                @php($subject = $row['subject'])
                                <tr>
                                    <td class="font-mono text-xs">{{ $subject->code }}</td>
                                    <td class="font-medium">{{ $subject->name }}</td>
                                    <td><x-ui.badge variant="neutral" size="xs">{{ $subject->group?->name ?? '—' }}</x-ui.badge></td>
                                    <td class="font-semibold">{{ $subject->kkm }}</td>
                                    <td class="w-72">
                                        <x-ui.select name="teachers[{{ $subject->id }}]" size="xs" placeholder="Belum ditugaskan">
                                            @foreach ($teachers as $teacher)
                                                <option value="{{ $teacher->id }}" @selected((int) $row['teacher_id'] === $teacher->id)>
                                                    {{ $teacher->name }}
                                                </option>
                                            @endforeach
                                        </x-ui.select>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-sm text-base-content/60">Belum ada mata pelajaran untuk tingkat {{ $selectedClassroom->grade_level }}.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </x-ui.table>

                    @if ($assignmentRows->isNotEmpty())
                        <div class="flex justify-end border-t border-base-300 pt-3">
                            <x-ui.button type="submit" variant="primary" size="sm">Simpan Pengampu {{ $selectedClassroom->name }}</x-ui.button>
                        </div>
                    @endif
                </form>
            @else
                <x-ui.alert variant="warning">Belum ada rombel aktif untuk diatur penugasan mengajarnya.</x-ui.alert>
            @endif
        </x-ui.card>
    </div>
</x-layouts::app>
