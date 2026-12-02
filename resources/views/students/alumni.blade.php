<x-layouts::app title="Alumni & Mutasi Keluar">
    <div class="space-y-4">
        <x-ui.card title="Arsip Alumni & Santri Mutasi Keluar" subtitle="Gabungan data santri lulus (kelas IX) dan santri keluar/pindah agar arsip nilai tetap terjaga">
            <x-slot:actions>
                <x-ui.button variant="error" size="sm" outline onclick="document.getElementById('modal-mutasi-keluar').showModal()">
                    Catat Mutasi Keluar
                </x-ui.button>
            </x-slot:actions>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Santri</th>
                        <th>Kategori</th>
                        <th>Kelas Terakhir</th>
                        <th>Tanggal</th>
                        <th>Sekolah Tujuan / Keterangan</th>
                        <th>No. Surat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alumni_and_mutations as $row)
                        <tr>
                            <td class="font-mono text-xs">{{ $row['nis'] }}</td>
                            <td class="font-medium">{{ $row['name'] }}</td>
                            <td>
                                @if ($row['category'] === 'Alumni (Lulus)')
                                    <x-ui.badge variant="primary" size="xs">{{ $row['category'] }}</x-ui.badge>
                                @else
                                    <x-ui.badge variant="warning" size="xs">{{ $row['category'] }}</x-ui.badge>
                                @endif
                            </td>
                            <td>{{ $row['last_class'] }}</td>
                            <td>{{ $row['date'] }}</td>
                            <td class="text-xs">{{ $row['destination'] }} — {{ $row['note'] }}</td>
                            <td class="font-mono text-xs">{{ $row['letter_no'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal id="modal-mutasi-keluar" title="Catat Santri Keluar / Pindah (Prototipe)">
            <div class="space-y-3">
                <x-ui.select label="Pilih Santri Aktif" name="student_nis" placeholder="Pilih santri">
                    @foreach ($students as $student)
                        <option value="{{ $student['nis'] }}">{{ $student['name'] }} ({{ $student['classroom'] }})</option>
                    @endforeach
                </x-ui.select>
                <div class="grid gap-3 sm:grid-cols-2">
                    <x-ui.input label="Tanggal Keluar" name="mutation_date" type="date" />
                    <x-ui.input label="Nomor Surat Pindah" name="letter_no" placeholder="Contoh: 012/MTs.23/X/2025" />
                </div>
                <x-ui.input label="Sekolah / Madrasah Tujuan" name="destination" placeholder="Nama sekolah tujuan" />
                <x-ui.textarea label="Alasan Keluar / Pindah" name="reason" rows="2" placeholder="Tuliskan alasan mutasi" />
            </div>
            <x-slot:actions>
                <x-ui.button variant="ghost" onclick="document.getElementById('modal-mutasi-keluar').close()">Tutup</x-ui.button>
                <x-ui.button variant="error" onclick="document.getElementById('modal-mutasi-keluar').close()">Catat Mutasi (Prototipe)</x-ui.button>
            </x-slot:actions>
        </x-ui.modal>
    </div>
</x-layouts::app>
