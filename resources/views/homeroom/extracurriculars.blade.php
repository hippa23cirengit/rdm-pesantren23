<x-layouts::app title="Ekstrakurikuler">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <x-ui.card title="Master Kegiatan Ekstrakurikuler" subtitle="Daftar kegiatan ekstrakurikuler beserta pembina dan jadwal latihan">
            <x-slot:actions>
                <x-ui.button variant="primary" size="sm" onclick="document.getElementById('modal-tambah-ekskul').showModal()">
                    Tambah Ekstrakurikuler
                </x-ui.button>
            </x-slot:actions>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Nama Ekstrakurikuler</th>
                        <th>Pembina / Koordinator</th>
                        <th>Jadwal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($extracurricularsMaster as $item)
                        <tr>
                            <td class="font-medium">{{ $item->name }}</td>
                            <td>{{ $item->coordinator?->name ?? 'Belum ditentukan' }}</td>
                            <td class="text-xs text-base-content/70">{{ $item->schedule ?? '—' }}</td>
                            <td>
                                <x-ui.dropdown :id="'aksi-ekskul-' . $item->id" label="Aksi" size="xs">
                                    <li><a href="{{ route('homeroom.extracurriculars.edit', $item) }}">Ubah Ekstrakurikuler</a></li>
                                    <li><a href="{{ route('homeroom.extracurricular-duty', ['ekskul' => $item->id]) }}">Input Nilai Ekskul</a></li>
                                </x-ui.dropdown>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-sm text-base-content/60">Belum ada data ekstrakurikuler.</td>
                        </tr>
                    @endforelse
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal id="modal-tambah-ekskul" title="Tambah Ekstrakurikuler">
            <form method="POST" action="{{ route('homeroom.extracurriculars.store') }}" class="space-y-3">
                @csrf
                <x-ui.input label="Nama Kegiatan" name="name" :value="old('name')" placeholder="Contoh: Marawis / Kaligrafi" required />
                <x-ui.select label="Pembina / Koordinator" name="coordinator_id" placeholder="Pilih guru pembina">
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected((int) old('coordinator_id') === $teacher->id)>{{ $teacher->name }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.input label="Jadwal Latihan" name="schedule" :value="old('schedule')" placeholder="Contoh: Kamis, 15.00 WIB" />

                <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                    <x-ui.button type="button" variant="ghost" onclick="document.getElementById('modal-tambah-ekskul').close()">Tutup</x-ui.button>
                    <x-ui.button type="submit" variant="primary">Simpan Ekstrakurikuler</x-ui.button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts::app>
