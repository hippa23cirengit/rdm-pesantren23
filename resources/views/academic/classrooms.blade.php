<x-layouts::app title="Kelas / Rombel">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Daftar Rombongan Belajar & Wali Kelas" subtitle="Pilih kurikulum dan wali kelas langsung pada kolom dropdown lalu klik simpan" icon="domain">
            <x-slot:actions>
                <x-ui.button variant="primary" size="sm" icon="plus" onclick="document.getElementById('modal-tambah-kelas').showModal()">
                    Tambah Rombel
                </x-ui.button>
            </x-slot:actions>

            <form method="POST" action="{{ route('academic.classrooms.homerooms.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <x-ui.table zebra>
                    <thead>
                        <tr>
                            <th>Nama Rombel</th>
                            <th>Tingkat</th>
                            <th>Kurikulum</th>
                            <th>Jumlah Santri</th>
                            <th>Wali Kelas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($classrooms as $classroom)
                            <tr>
                                <td class="font-semibold">{{ $classroom->name }}</td>
                                <td>Kelas {{ $classroom->grade_level }}</td>
                                <td class="w-56">
                                    <x-ui.select name="curriculums[{{ $classroom->id }}]" size="xs">
                                        @foreach ($curriculums as $curriculum)
                                            <option value="{{ $curriculum->id }}" @selected((int) $classroom->curriculum_id === $curriculum->id)>
                                                {{ $curriculum->name }}
                                            </option>
                                        @endforeach
                                    </x-ui.select>
                                </td>
                                <td>{{ $classroom->enrollments_count }} santri</td>
                                <td class="w-72">
                                    <x-ui.select name="homerooms[{{ $classroom->id }}]" size="xs" placeholder="Belum ditentukan">
                                        @foreach ($teachers as $teacher)
                                            <option value="{{ $teacher->id }}" @selected((int) $classroom->homeroom_teacher_id === $teacher->id)>
                                                {{ $teacher->name }}
                                            </option>
                                        @endforeach
                                    </x-ui.select>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-sm text-base-content/60">Belum ada rombel pada periode aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-ui.table>

                @if ($classrooms->isNotEmpty())
                    <div class="flex justify-end border-t border-base-300 pt-3">
                        <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan Pengaturan Rombel</x-ui.button>
                    </div>
                @endif
            </form>
        </x-ui.card>

        <x-ui.modal id="modal-tambah-kelas" title="Tambah Rombel Baru">
            <form method="POST" action="{{ route('academic.classrooms.store') }}" class="space-y-3">
                @csrf
                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.select label="Tingkat" name="grade_level" required>
                        <option value="VII" @selected(old('grade_level') === 'VII')>Kelas VII</option>
                        <option value="VIII" @selected(old('grade_level') === 'VIII')>Kelas VIII</option>
                        <option value="IX" @selected(old('grade_level') === 'IX')>Kelas IX</option>
                    </x-ui.select>
                    <x-ui.input label="Nama Rombel" name="name" :value="old('name')" placeholder="Contoh: VII B" required />
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.select label="Kurikulum" name="curriculum_id" required>
                        @foreach ($curriculums as $curriculum)
                            <option value="{{ $curriculum->id }}" @selected((int) old('curriculum_id', $selectedCurriculum?->id) === $curriculum->id)>
                                {{ $curriculum->name }}
                            </option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.select label="Wali Kelas" name="homeroom_teacher_id" placeholder="Pilih wali kelas">
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected((int) old('homeroom_teacher_id') === $teacher->id)>{{ $teacher->name }}</option>
                        @endforeach
                    </x-ui.select>
                </div>

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button type="button" variant="ghost" onclick="document.getElementById('modal-tambah-kelas').close()">Tutup</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan Rombel</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts::app>
