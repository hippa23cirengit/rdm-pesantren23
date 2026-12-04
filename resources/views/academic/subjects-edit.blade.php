<x-layouts::app title="Ubah Mata Pelajaran">
    <div class="space-y-4">
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        @php($backParams = $subject->curriculum_id ? ['kurikulum' => $subject->curriculum_id] : [])
        <x-ui.card title="Ubah Mata Pelajaran & KKM" :subtitle="'Kurikulum: ' . ($subject->curriculum?->name ?? 'Kurikulum Merdeka') . ' — Perbarui ' . $subject->name" icon="menu_book">
            <x-slot:actions>
                <x-ui.button :href="route('academic.subjects', $backParams)" variant="ghost" size="xs" icon="arrow_left">Kembali</x-ui.button>
            </x-slot:actions>

            <form method="POST" action="{{ route('academic.subjects.update', $subject) }}" class="space-y-3">
                @csrf
                @method('PUT')
                <x-ui.input type="hidden" name="curriculum_id" :value="$subject->curriculum_id" />

                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.input label="Kode Mapel" name="code" :value="old('code', $subject->code)" required />
                    <x-ui.input label="KKM" name="kkm" type="number" min="0" max="100" :value="old('kkm', $subject->kkm)" required />
                </div>
                <x-ui.input label="Nama Mata Pelajaran" name="name" :value="old('name', $subject->name)" required />
                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.select label="Kelompok" name="subject_group_id" required>
                        @foreach ($subjectGroups as $group)
                            <option value="{{ $group->id }}" @selected((int) old('subject_group_id', $subject->subject_group_id) === $group->id)>{{ $group->name }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.select label="Tingkat" name="grade_level" required>
                        <option value="VII" @selected(old('grade_level', $subject->grade_level) === 'VII')>Kelas VII</option>
                        <option value="VIII" @selected(old('grade_level', $subject->grade_level) === 'VIII')>Kelas VIII</option>
                        <option value="IX" @selected(old('grade_level', $subject->grade_level) === 'IX')>Kelas IX</option>
                    </x-ui.select>
                </div>

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button :href="route('academic.subjects', $backParams)" variant="ghost" size="sm">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts::app>
