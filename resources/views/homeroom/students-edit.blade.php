<x-layouts::app title="Wali Kelas — Lengkapi Biodata Santri">
    <div class="space-y-4">
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Lengkapi Biodata Santri" :subtitle="$student->name . ($classroom ? ' • Kelas ' . $classroom->name : '')" icon="groups">
            <x-slot:actions>
                <x-ui.button :href="route('homeroom.students', $classroom ? ['kelas' => $classroom->id] : [])" variant="ghost" size="xs" icon="arrow_left">Kembali</x-ui.button>
            </x-slot:actions>

            <form method="POST" action="{{ route('homeroom.students.update', $student) }}" class="space-y-4">
                @csrf
                @method('PUT')

                @include('students.partials.biodata-fields', [
                    'student' => $student,
                    'showClassroomSelect' => false,
                ])

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button :href="route('homeroom.students', $classroom ? ['kelas' => $classroom->id] : [])" variant="ghost" size="sm">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan Biodata</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts::app>
