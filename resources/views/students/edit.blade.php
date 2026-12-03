<x-layouts::app title="Ubah Data Santri">
    <div class="space-y-4">
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Ubah Biodata Santri" :subtitle="'Perbarui data induk lengkap ' . $student->name">
            <x-slot:actions>
                <x-ui.button :href="route('students.show', $student)" variant="ghost" size="xs">Kembali</x-ui.button>
            </x-slot:actions>

            <form method="POST" action="{{ route('students.update', $student) }}" class="space-y-4">
                @csrf
                @method('PUT')

                @include('students.partials.biodata-fields', [
                    'student' => $student,
                    'classrooms' => $classrooms,
                    'currentClassroomId' => $currentClassroomId,
                    'showClassroomSelect' => true,
                ])

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button :href="route('students.show', $student)" variant="ghost" size="sm">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts::app>
