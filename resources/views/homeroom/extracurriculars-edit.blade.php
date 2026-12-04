<x-layouts::app title="Ubah Ekstrakurikuler">
    <div class="space-y-4">
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Ubah Ekstrakurikuler" :subtitle="'Perbarui data ' . $extracurricular->name" icon="sports_martial_arts">
            <x-slot:actions>
                <x-ui.button :href="route('homeroom.extracurriculars')" variant="ghost" size="xs" icon="arrow_left">Kembali</x-ui.button>
            </x-slot:actions>

            <form method="POST" action="{{ route('homeroom.extracurriculars.update', $extracurricular) }}" class="space-y-3">
                @csrf
                @method('PUT')

                <x-ui.input label="Nama Kegiatan" name="name" :value="old('name', $extracurricular->name)" required />
                <x-ui.select label="Pembina / Koordinator" name="coordinator_id" placeholder="Belum ditentukan">
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected((int) old('coordinator_id', $extracurricular->coordinator_id) === $teacher->id)>
                            {{ $teacher->name }}
                        </option>
                    @endforeach
                </x-ui.select>
                <x-ui.input label="Jadwal Latihan" name="schedule" :value="old('schedule', $extracurricular->schedule)" />

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button :href="route('homeroom.extracurriculars')" variant="ghost" size="sm">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts::app>
