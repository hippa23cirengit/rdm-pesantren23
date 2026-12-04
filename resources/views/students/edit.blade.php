<x-layouts::app title="Ubah Data Santri">
    <div class="space-y-4">
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Ubah Biodata Santri" :subtitle="'Perbarui data induk lengkap ' . $student->name" icon="groups">
            <x-slot:actions>
                <x-ui.button :href="route('students.show', $student)" variant="ghost" size="xs" icon="arrow_left">Kembali</x-ui.button>
            </x-slot:actions>

            <form method="POST" action="{{ route('students.update', $student) }}" class="space-y-4">
                @csrf
                @method('PUT')

                @if ($currentClassroomId !== null && $canEditClassroom)
                    <x-ui.alert variant="info">
                        Koreksi rombel penempatan tersedia karena santri belum memiliki nilai, absensi, atau catatan akademik pada periode berjalan.
                    </x-ui.alert>
                @elseif ($currentClassroomId !== null)
                    <x-ui.alert variant="info">
                        Santri saat ini terdaftar di rombel <strong>{{ $currentClassroom?->name ?? '-' }}</strong> dan sudah memiliki catatan/nilai pada periode berjalan. Untuk memindahkan ke rombel lain yang setingkat, gunakan menu <a href="{{ route('students.transfers') }}" class="link font-semibold">Santri → Pindah Kelas</a>.
                    </x-ui.alert>
                @endif

                @include('students.partials.biodata-fields', [
                    'student' => $student,
                    'classrooms' => $classrooms,
                    'currentClassroomId' => $currentClassroomId,
                    'showClassroomSelect' => $canEditClassroom,
                ])

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button :href="route('students.show', $student)" variant="ghost" size="sm">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts::app>
