<x-layouts::app title="Pengaturan Akademik">
    <div class="space-y-4">
        <div class="grid gap-4 lg:grid-cols-2">
            <x-ui.card title="Profil Madrasah" subtitle="Identitas lembaga untuk kop leger dan rapor">
                <x-slot:actions>
                    <x-ui.button variant="primary" size="xs" onclick="document.getElementById('modal-periode').showModal()">
                        Atur Periode Aktif
                    </x-ui.button>
                </x-slot:actions>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-base-content/60">Nama Madrasah</p>
                        <p class="text-sm font-semibold">{{ $school['name'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">NSM / NPSN</p>
                        <p class="text-sm font-medium">{{ $school['nsm'] }} / {{ $school['npsn'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">Mudir / Kepala Madrasah</p>
                        <p class="text-sm font-medium">{{ $school['mudir'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">Waka Kurikulum</p>
                        <p class="text-sm font-medium">{{ $school['curriculum_head'] }}</p>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card title="Periode, Bobot & Syarat Kenaikan" subtitle="Acuan perhitungan nilai otomatis">
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-base-content/60">Periode Aktif</p>
                        <p class="text-sm font-semibold">{{ $period['academic_year'] }} • {{ $period['semester'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">Titimangsa Rapor</p>
                        <p class="text-sm font-medium">{{ $period['report_date'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">Bobot Nilai (NH / PTS / PAS)</p>
                        <p class="text-sm font-medium">
                            {{ $period['weights']['nh'] }}% / {{ $period['weights']['pts'] }}% / {{ $period['weights']['pas'] }}%
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/60">Syarat Kenaikan Kelas</p>
                        <p class="text-xs text-base-content/80">
                            Hadir min {{ $period['promotion']['min_attendance_percent'] }}%, maks {{ $period['promotion']['max_unfinished_subjects'] }} mapel belum tuntas, sikap min {{ $period['promotion']['min_attitude_score'] }}
                        </p>
                    </div>
                </div>
            </x-ui.card>
        </div>

        <x-ui.card title="Daftar Rombel & Wali Kelas" subtitle="Rombongan belajar aktif pada periode berjalan">
            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Rombel</th>
                        <th>Tingkat</th>
                        <th>Wali Kelas</th>
                        <th>Jumlah Santri</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($classrooms as $classroom)
                        <tr>
                            <td class="font-semibold">{{ $classroom['name'] }}</td>
                            <td>Kelas {{ $classroom['grade'] }}</td>
                            <td>{{ $classroom['homeroom'] }}</td>
                            <td>{{ $classroom['student_count'] }} santri</td>
                            <td>
                                <x-ui.button variant="ghost" size="xs">Kelola</x-ui.button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.card title="Daftar Mata Pelajaran & Guru Pengampu" subtitle="Dikelompokkan berdasarkan bidang kajian pesantren">
            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Mata Pelajaran</th>
                        <th>Bidang Kajian</th>
                        <th>Tingkat</th>
                        <th>KKM</th>
                        <th>Guru Pengampu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subjects as $subject)
                        <tr>
                            <td class="font-mono text-xs">{{ $subject['code'] }}</td>
                            <td class="font-medium">{{ $subject['name'] }}</td>
                            <td><x-ui.badge variant="neutral" size="xs">{{ $subject['category'] }}</x-ui.badge></td>
                            <td>Kelas {{ $subject['grade'] }}</td>
                            <td class="font-semibold">{{ $subject['kkm'] }}</td>
                            <td>{{ $subject['teacher'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.modal id="modal-periode" title="Atur Periode Aktif & Bobot (Prototipe)">
            <div class="space-y-3">
                <x-ui.input label="Tahun Pelajaran" name="academic_year" value="2025/2026" />
                <x-ui.select label="Semester" name="semester">
                    <option value="ganjil" selected>Ganjil</option>
                    <option value="genap">Genap</option>
                </x-ui.select>
                <div class="grid grid-cols-3 gap-2">
                    <x-ui.input label="Bobot NH (%)" name="weight_nh" type="number" value="70" />
                    <x-ui.input label="Bobot PTS (%)" name="weight_pts" type="number" value="0" />
                    <x-ui.input label="Bobot PAS (%)" name="weight_pas" type="number" value="30" />
                </div>
            </div>
            <x-slot:actions>
                <x-ui.button variant="ghost" onclick="document.getElementById('modal-periode').close()">Tutup</x-ui.button>
                <x-ui.button variant="primary" onclick="document.getElementById('modal-periode').close()">Simpan (Prototipe)</x-ui.button>
            </x-slot:actions>
        </x-ui.modal>
    </div>
</x-layouts::app>
