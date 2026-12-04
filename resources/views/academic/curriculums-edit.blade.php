<x-layouts::app title="Ubah Master Kurikulum">
    <div class="space-y-4">
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Ubah Master Kurikulum" :subtitle="'Perbarui identitas kurikulum ' . $curriculum->name" icon="layers">
            <x-slot:actions>
                <x-ui.button :href="route('academic.subjects', ['tab' => 'kurikulum'])" variant="ghost" size="xs" icon="arrow_left">Kembali</x-ui.button>
            </x-slot:actions>

            <form method="POST" action="{{ route('academic.curriculums.update', $curriculum) }}" class="space-y-3">
                @csrf
                @method('PUT')

                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.input label="Kode Kurikulum" name="code" :value="old('code', $curriculum->code)" placeholder="Contoh: KURMED" required />
                    <x-ui.input label="Nama Kurikulum" name="name" :value="old('name', $curriculum->name)" placeholder="Contoh: Kurikulum Merdeka" required />
                </div>

                <x-ui.checkbox
                    name="is_default"
                    value="1"
                    label="Jadikan kurikulum bawaan (default) untuk rombel baru dan kelas VII"
                    :checked="(bool) old('is_default', $curriculum->is_default)"
                />

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button :href="route('academic.subjects', ['tab' => 'kurikulum'])" variant="ghost" size="sm">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts::app>
