<x-layouts::app title="Catatan Wali Kelas">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        @if ($classroom === null)
            <x-ui.card title="Catatan Wali Kelas" icon="assignment">
                <x-ui.alert variant="warning">Belum ada rombel binaan pada periode aktif.</x-ui.alert>
            </x-ui.card>
        @else
            <x-ui.card title="Catatan Wali Kelas" :subtitle="$classroom->name" icon="assignment">
                @if ($students->isNotEmpty())
                    <x-slot:actions>
                        <x-ui.button type="submit" form="form-catatan-walas" variant="primary" size="sm" icon="save">
                            Simpan
                        </x-ui.button>
                    </x-slot:actions>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-base-content/65">Tuliskan catatan pembinaan untuk masing-masing santri pada semester aktif.</p>
                    <div class="w-full max-w-xs">
                        <x-ui.input
                            name="search_catatan"
                            placeholder="Cari nama atau NISN santri..."
                            oninput="(function(input){var q=input.value.trim().toLowerCase();document.querySelectorAll('#tabel-catatan-walas tbody tr[data-search]').forEach(function(tr){tr.classList.toggle('hidden',q!==''&&!tr.dataset.search.includes(q));});})(this)"
                        />
                    </div>
                </div>

                <form id="form-catatan-walas" method="POST" action="{{ route('homeroom.notes.save') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <x-ui.input type="hidden" name="classroom_id" :value="$classroom->id" />

                    <x-ui.table id="tabel-catatan-walas" zebra>
                        <thead>
                            <tr>
                                <th class="w-12 text-center">No</th>
                                <th class="w-36">NISN</th>
                                <th class="min-w-48">Nama</th>
                                <th class="w-16 text-center">L/P</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $row)
                                @php($student = $row['student'])
                                @php($sid = $student->id)
                                <tr data-search="{{ strtolower($student->name . ' ' . ($student->nisn ?? $student->nis)) }}">
                                    <td class="text-center font-mono text-xs tabular-nums">{{ $loop->iteration }}</td>
                                    <td class="font-mono text-xs tabular-nums">{{ $student->nisn ?? $student->nis }}</td>
                                    <td class="font-medium uppercase">{{ $student->name }}</td>
                                    <td class="text-center">{{ $student->gender }}</td>
                                    <td class="min-w-72">
                                        <x-ui.textarea
                                            name="notes[{{ $sid }}]"
                                            rows="2"
                                            size="sm"
                                            placeholder="Catatan Wali Kelas.."
                                        >{{ $row['note'] }}</x-ui.textarea>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-sm text-base-content/60">Belum ada santri aktif pada rombel ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </x-ui.table>

                    @if ($students->isNotEmpty())
                        <div class="flex justify-end border-t border-base-300 pt-3">
                            <x-ui.button type="submit" variant="primary" size="sm" icon="save">Simpan</x-ui.button>
                        </div>
                    @endif
                </form>
            </x-ui.card>
        @endif
    </div>
</x-layouts::app>
