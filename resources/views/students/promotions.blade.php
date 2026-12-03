<x-layouts::app title="Naik Kelas">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Proses Kenaikan Kelas & Kelulusan Massal" subtitle="Santri VII/VIII naik ke tingkat berikutnya; santri kelas IX otomatis masuk ke Alumni">
            <form method="GET" action="{{ route('students.promotions') }}" class="flex flex-wrap items-end gap-3 border-b border-base-300 pb-4">
                <div class="w-full max-w-xs">
                    <x-ui.select label="Rombel Asal" name="asal">
                        @foreach ($classrooms as $classroom)
                            <option value="{{ $classroom->id }}" @selected($sourceClassroomId === $classroom->id)>
                                {{ $classroom->name }} (Kelas {{ $classroom->grade_level }})
                            </option>
                        @endforeach
                    </x-ui.select>
                </div>
                <x-ui.button type="submit" variant="neutral" size="sm">Tampilkan Santri</x-ui.button>
            </form>

            @if ($sourceClassroomId !== null)
                <form method="POST" action="{{ route('students.promotions.store') }}" class="space-y-4">
                    @csrf
                    <x-ui.input type="hidden" name="source_classroom_id" :value="$sourceClassroomId" />

                    <div class="w-full max-w-md">
                        <x-ui.select label="Tujuan Kenaikan / Kelulusan" name="target_destination" required>
                            @foreach ($allClassrooms as $classroom)
                                @if ($classroom->id !== $sourceClassroomId)
                                    <option value="{{ $classroom->id }}">
                                        {{ $classroom->name }} ({{ $classroom->period?->label() ?? 'Periode' }})
                                    </option>
                                @endif
                            @endforeach
                            <option value="ALUMNI">Lulus (Arsipkan ke Alumni)</option>
                        </x-ui.select>
                    </div>

                    <x-ui.table zebra>
                        <thead>
                            <tr>
                                <th>Pilih</th>
                                <th>NIS</th>
                                <th>Nama Santri</th>
                                <th>Rombel Saat Ini</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sourceEnrollments as $enrollment)
                                <tr>
                                    <td>
                                        <x-ui.checkbox name="student_ids[]" :value="$enrollment->student_id" checked />
                                    </td>
                                    <td class="font-mono text-xs">{{ $enrollment->student->nis }}</td>
                                    <td class="font-medium">{{ $enrollment->student->name }}</td>
                                    <td>{{ $enrollment->classroom?->name ?? '—' }}</td>
                                    <td><x-ui.badge variant="success" size="xs">Aktif</x-ui.badge></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-sm text-base-content/60">Tidak ada santri aktif pada rombel asal ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </x-ui.table>

                    @if ($sourceEnrollments->isNotEmpty())
                        <div class="flex justify-end border-t border-base-300 pt-3">
                            <x-ui.button type="submit" variant="primary" size="sm">Proses Kenaikan / Kelulusan</x-ui.button>
                        </div>
                    @endif
                </form>
            @else
                <x-ui.alert variant="warning">Belum ada rombel aktif untuk diproses.</x-ui.alert>
            @endif
        </x-ui.card>
    </div>
</x-layouts::app>
