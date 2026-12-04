<x-layouts::app title="Ubah Mata Pelajaran">
    <div class="space-y-4">
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        @php
            $backParams = $subject->curriculum_id ? ['kurikulum' => $subject->curriculum_id] : [];
            $kkmMap = $subject->orderedGradeLevels()->pluck('kkm', 'grade_level')->all();
        @endphp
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
                    <x-ui.select label="Kelompok" name="subject_group_id" required>
                        @foreach ($subjectGroups as $group)
                            <option value="{{ $group->id }}" @selected((int) old('subject_group_id', $subject->subject_group_id) === $group->id)>{{ $group->name }}</option>
                        @endforeach
                    </x-ui.select>
                </div>
                <x-ui.input label="Nama Mata Pelajaran" name="name" :value="old('name', $subject->name)" required />

                @include('academic.partials.subject-grade-kkm-fields', [
                    'initialLevels' => $subject->gradeLevelLabels(),
                    'kkmMap' => $kkmMap,
                ])

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button :href="route('academic.subjects', $backParams)" variant="ghost" size="sm">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts::app>
