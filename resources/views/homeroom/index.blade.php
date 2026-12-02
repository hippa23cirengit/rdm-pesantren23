<x-layouts::app title="Workspace Wali Kelas">
    <div class="space-y-4">
        <x-ui.card title="Pantau Progres Setoran Nilai — Rombel {{ $classroom }}" subtitle="Wali Kelas: {{ $homeroom_teacher }}">
            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                        <th>Terisi</th>
                        <th>Status Kirim</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subject_progress as $item)
                        <tr>
                            <td class="font-medium">{{ $item['subject'] }}</td>
                            <td>{{ $item['teacher'] }}</td>
                            <td>{{ $item['filled'] }} santri</td>
                            <td>
                                @if ($item['status'] === 'Terkirim')
                                    <x-ui.badge variant="success" size="xs">Terkirim</x-ui.badge>
                                @else
                                    <x-ui.badge variant="warning" size="xs">Draft</x-ui.badge>
                                @endif
                            </td>
                            <td>
                                @if ($item['status'] === 'Terkirim')
                                    <x-ui.button variant="ghost" size="xs">Buka Kunci</x-ui.button>
                                @else
                                    <span class="text-xs text-base-content/50">Menunggu guru</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.card title="Rekap Absensi, Ekstrakurikuler, Sikap & Catatan Wali Kelas" subtitle="Melengkapi data non-akademik sebelum cetak leger dan rapor">
            <x-slot:actions>
                <x-ui.button variant="primary" size="sm" onclick="document.getElementById('modal-catatan-wali').showModal()">
                    Edit Rekap Santri
                </x-ui.button>
            </x-slot:actions>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Santri</th>
                        <th>S / I / A</th>
                        <th>Ekstrakurikuler</th>
                        <th>Rata Sikap</th>
                        <th>Belum Tuntas</th>
                        <th>Catatan Wali Kelas</th>
                        <th>Kenaikan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td class="font-mono text-xs">{{ $student['nis'] }}</td>
                            <td class="font-medium">{{ $student['name'] }}</td>
                            <td>{{ $student['sick'] }} / {{ $student['permission'] }} / {{ $student['absent'] }}</td>
                            <td>{{ $student['extracurricular'] }}</td>
                            <td class="font-semibold">{{ $student['attitude_avg'] }}</td>
                            <td>{{ $student['unfinished_count'] }} mapel</td>
                            <td class="max-w-xs text-xs">{{ $student['note'] }}</td>
                            <td>
                                @if ($student['decision'] === 'Memenuhi Syarat')
                                    <x-ui.badge variant="success" size="xs">{{ $student['decision'] }}</x-ui.badge>
                                @else
                                    <x-ui.badge variant="warning" size="xs">{{ $student['decision'] }}</x-ui.badge>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal id="modal-catatan-wali" title="Input Rekap Wali Kelas (Prototipe)">
            <div class="space-y-3">
                <x-ui.select label="Pilih Santri" name="student_id">
                    @foreach ($students as $student)
                        <option value="{{ $student['nis'] }}">{{ $student['name'] }}</option>
                    @endforeach
                </x-ui.select>
                <div class="grid grid-cols-3 gap-2">
                    <x-ui.input label="Sakit" name="sick" type="number" value="1" />
                    <x-ui.input label="Izin" name="permission" type="number" value="1" />
                    <x-ui.input label="Alpha" name="absent" type="number" value="0" />
                </div>
                <x-ui.select label="Ekstrakurikuler" name="extracurricular">
                    <option value="pramuka">Pramuka</option>
                    <option value="tahfidz">Tahfidz Club</option>
                    <option value="silat">Pencak Silat</option>
                </x-ui.select>
                <x-ui.textarea label="Catatan Wali Kelas" name="note" rows="3">Ananda menunjukkan kedisiplinan dan semangat belajar yang baik.</x-ui.textarea>
            </div>
            <x-slot:actions>
                <x-ui.button variant="ghost" onclick="document.getElementById('modal-catatan-wali').close()">Tutup</x-ui.button>
                <x-ui.button variant="primary" onclick="document.getElementById('modal-catatan-wali').close()">Simpan (Prototipe)</x-ui.button>
            </x-slot:actions>
        </x-ui.modal>
    </div>
</x-layouts::app>
