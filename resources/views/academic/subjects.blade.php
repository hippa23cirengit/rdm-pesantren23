<x-layouts::app title="Mata Pelajaran & KKM">
    <div class="space-y-4">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif
        @if ($errors->any())
            <x-ui.alert variant="error">{{ $errors->first() }}</x-ui.alert>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3 rounded-box border border-base-300 bg-base-100 p-3">
            <div class="flex flex-wrap items-center gap-2">
                <x-ui.button
                    :href="route('academic.subjects')"
                    :variant="$activeTab === 'mapel' ? 'primary' : 'ghost'"
                    size="sm"
                >
                    Daftar Mata Pelajaran
                </x-ui.button>
                <x-ui.button
                    :href="route('academic.subjects', ['tab' => 'kelompok'])"
                    :variant="$activeTab === 'kelompok' ? 'primary' : 'ghost'"
                    size="sm"
                >
                    Kelompok Mapel
                </x-ui.button>
            </div>

            <x-ui.badge variant="neutral" size="xs">{{ $subjectGroups->count() }} kelompok aktif</x-ui.badge>
        </div>

        @if ($activeTab === 'kelompok')
            <x-ui.card title="Master Kelompok Mata Pelajaran" subtitle="Kelompok dapat ditambah, diubah namanya, dan diatur urutan tampilnya pada cetak rapor">
                <x-slot:actions>
                    <x-ui.button variant="primary" size="sm" onclick="document.getElementById('modal-tambah-kelompok').showModal()">
                        Tambah Kelompok
                    </x-ui.button>
                </x-slot:actions>

                <x-ui.table zebra>
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Nama Kelompok</th>
                            <th>Jumlah Mapel</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subjectGroups as $group)
                            <tr>
                                <td class="font-semibold">{{ $group->sort_order }}</td>
                                <td class="font-medium">{{ $group->name }}</td>
                                <td>{{ $group->subjects_count }} mapel</td>
                                <td>
                                    <x-ui.dropdown :id="'aksi-kelompok-' . $group->id" label="Aksi" size="xs">
                                        <li>
                                            <a href="{{ route('academic.subject-groups.edit', $group) }}">Ubah Kelompok</a>
                                        </li>
                                        @if ($group->subjects_count === 0)
                                            <li>
                                                <form method="POST" action="{{ route('academic.subject-groups.destroy', $group) }}" onsubmit="return confirm('Hapus kelompok mapel ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-ui.button type="submit" variant="ghost" size="xs" class="w-full justify-start text-error">
                                                        Hapus Kelompok
                                                    </x-ui.button>
                                                </form>
                                            </li>
                                        @endif
                                    </x-ui.dropdown>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-sm text-base-content/60">Belum ada kelompok mata pelajaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-ui.table>
            </x-ui.card>

            <x-ui.modal id="modal-tambah-kelompok" title="Tambah Kelompok Mata Pelajaran">
                <form method="POST" action="{{ route('academic.subject-groups.store') }}" class="space-y-3">
                    @csrf
                    <x-ui.input label="Nama Kelompok" name="name" :value="old('name')" placeholder="Contoh: Muatan Pesantren / Kelompok A" required />
                    <x-ui.input label="Urutan Tampil di Rapor" name="sort_order" type="number" :value="old('sort_order', $subjectGroups->count() + 1)" min="1" required />

                    <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                        <x-ui.button type="button" variant="ghost" onclick="document.getElementById('modal-tambah-kelompok').close()">Tutup</x-ui.button>
                        <x-ui.button type="submit" variant="primary">Simpan Kelompok</x-ui.button>
                    </div>
                </form>
            </x-ui.modal>
        @else
            <x-ui.card title="Daftar Mata Pelajaran & KKM" subtitle="Dikelompokkan berdasarkan master Kelompok yang dapat dikustomisasi">
                <x-slot:actions>
                    <x-ui.button :href="route('academic.subjects', ['tab' => 'kelompok'])" variant="secondary" size="sm" outline>
                        Kelola Kelompok
                    </x-ui.button>
                    <x-ui.button variant="secondary" size="sm" outline onclick="document.getElementById('modal-import-mapel').showModal()">
                        Import Excel
                    </x-ui.button>
                    <x-ui.button variant="primary" size="sm" onclick="document.getElementById('modal-tambah-mapel').showModal()">
                        Tambah Mata Pelajaran
                    </x-ui.button>
                </x-slot:actions>

                <x-ui.table zebra>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelompok</th>
                            <th>Tingkat</th>
                            <th>KKM</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subjects as $subject)
                            <tr>
                                <td class="font-mono text-xs">{{ $subject->code }}</td>
                                <td class="font-medium">{{ $subject->name }}</td>
                                <td><x-ui.badge variant="neutral" size="xs">{{ $subject->group?->name ?? '—' }}</x-ui.badge></td>
                                <td>Kelas {{ $subject->grade_level }}</td>
                                <td class="font-bold text-primary">{{ $subject->kkm }}</td>
                                <td>
                                    <x-ui.button :href="route('academic.subjects.edit', $subject)" variant="ghost" size="xs">Ubah</x-ui.button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-sm text-base-content/60">Belum ada data mata pelajaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-ui.table>
            </x-ui.card>

            <x-ui.modal id="modal-tambah-mapel" title="Tambah Mata Pelajaran & KKM">
                <form method="POST" action="{{ route('academic.subjects.store') }}" class="space-y-3">
                    @csrf
                    <div class="grid gap-3 sm:grid-cols-2">
                        <x-ui.input label="Kode Mapel" name="code" :value="old('code')" placeholder="Contoh: FQH-7" required />
                        <x-ui.input label="KKM" name="kkm" type="number" min="0" max="100" :value="old('kkm', 75)" required />
                    </div>
                    <x-ui.input label="Nama Mata Pelajaran" name="name" :value="old('name')" placeholder="Contoh: Fiqih" required />
                    <div class="grid gap-3 sm:grid-cols-2">
                        <x-ui.select label="Kelompok" name="subject_group_id" required>
                            @foreach ($subjectGroups as $group)
                                <option value="{{ $group->id }}" @selected((int) old('subject_group_id') === $group->id)>{{ $group->name }}</option>
                            @endforeach
                        </x-ui.select>
                        <x-ui.select label="Tingkat" name="grade_level" required>
                            <option value="VII" @selected(old('grade_level') === 'VII')>Kelas VII</option>
                            <option value="VIII" @selected(old('grade_level') === 'VIII')>Kelas VIII</option>
                            <option value="IX" @selected(old('grade_level') === 'IX')>Kelas IX</option>
                        </x-ui.select>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                        <x-ui.button type="button" variant="ghost" onclick="document.getElementById('modal-tambah-mapel').close()">Tutup</x-ui.button>
                        <x-ui.button type="submit" variant="primary">Simpan Mata Pelajaran</x-ui.button>
                    </div>
                </form>
            </x-ui.modal>

            <x-ui.modal id="modal-import-mapel" title="Import Mata Pelajaran & KKM via Excel">
                <form method="POST" action="{{ route('academic.subjects.import') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <x-ui.alert variant="info">
                        Unduh template terlebih dahulu. Kode mapel yang sama akan memperbarui data mapel yang sudah ada; kelompok baru dibuat otomatis.
                    </x-ui.alert>

                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-box border border-base-300 bg-base-200/40 p-3">
                        <span class="text-xs text-base-content/80">1. Unduh template mapel (.xlsx):</span>
                        <x-ui.button :href="route('academic.subjects.template')" variant="secondary" size="xs" outline>
                            Download Template Excel
                        </x-ui.button>
                    </div>

                    <x-ui.input label="2. Unggah File Excel (.xlsx / .csv)" name="excel_file" type="file" accept=".xlsx,.csv" required />

                    <div class="flex justify-end gap-2 border-t border-base-300 pt-3">
                        <x-ui.button type="button" variant="ghost" onclick="document.getElementById('modal-import-mapel').close()">Tutup</x-ui.button>
                        <x-ui.button type="submit" variant="primary">Mulai Import Excel</x-ui.button>
                    </div>
                </form>
            </x-ui.modal>
        @endif
    </div>
</x-layouts::app>
