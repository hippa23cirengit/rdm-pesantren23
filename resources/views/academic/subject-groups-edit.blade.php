<x-layouts::app title="Ubah Kelompok Mapel">
    <div class="space-y-4">
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Ubah Kelompok Mata Pelajaran" :subtitle="'Perbarui kelompok ' . $group->name">
            <x-slot:actions>
                <x-ui.button :href="route('academic.subjects', ['tab' => 'kelompok'])" variant="ghost" size="xs">Kembali</x-ui.button>
            </x-slot:actions>

            <form method="POST" action="{{ route('academic.subject-groups.update', $group) }}" class="space-y-3">
                @csrf
                @method('PUT')

                <x-ui.input label="Nama Kelompok" name="name" :value="old('name', $group->name)" required />
                <x-ui.input label="Urutan Tampil di Rapor" name="sort_order" type="number" min="1" :value="old('sort_order', $group->sort_order)" required />

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button :href="route('academic.subjects', ['tab' => 'kelompok'])" variant="ghost" size="sm">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary" size="sm">Simpan Perubahan</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-layouts::app>
