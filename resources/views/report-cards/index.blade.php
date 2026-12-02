<x-layouts::app title="Leger & Cetak Rapor">
    <div class="space-y-4">
        <x-ui.card title="Cetak Massal & Daftar Rapor Santri — {{ $classroom }}" subtitle="Periode {{ $period }} • Titimangsa: {{ $report_date }}">
            <x-slot:actions>
                <x-ui.button variant="secondary" size="xs" outline>Cetak Sampul Massal</x-ui.button>
                <x-ui.button variant="secondary" size="xs" outline>Cetak Biodata Massal</x-ui.button>
                <x-ui.button variant="secondary" size="xs" outline>Leger PDF</x-ui.button>
                <x-ui.button variant="secondary" size="xs" outline>Leger Excel</x-ui.button>
                <x-ui.button variant="primary" size="xs">Cetak Semua Rapor (Batch)</x-ui.button>
            </x-slot:actions>

            <div class="grid gap-3 md:grid-cols-2">
                <x-ui.select label="Tingkat" name="grade">
                    <option value="VII" selected>Kelas VII</option>
                    <option value="VIII">Kelas VIII</option>
                    <option value="IX">Kelas IX</option>
                </x-ui.select>
                <x-ui.select label="Rombel" name="classroom">
                    <option value="VII A" selected>VII A</option>
                    <option value="VIII A">VIII A</option>
                    <option value="IX A">IX A</option>
                </x-ui.select>
            </div>

            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>NISN</th>
                        <th>Nama Santri</th>
                        <th>L/P</th>
                        <th>Tempat, Tanggal Lahir</th>
                        <th>Cetak Individu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students_for_print as $student)
                        <tr>
                            <td class="font-mono text-xs">{{ $student['nisn'] }}</td>
                            <td class="font-medium">{{ $student['name'] }}</td>
                            <td>{{ $student['gender'] }}</td>
                            <td class="text-xs text-base-content/70">{{ $student['birth'] }}</td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    <x-ui.button variant="ghost" size="xs">Sampul</x-ui.button>
                                    <x-ui.button variant="ghost" size="xs">Biodata</x-ui.button>
                                    <x-ui.button variant="primary" size="xs" outline>Rapor Nilai</x-ui.button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.card title="Leger Nilai Kelas — {{ $classroom }}" subtitle="Rekap nilai seluruh santri sebelum dibagikan">
            <x-ui.table zebra>
                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>NIS</th>
                        <th>Nama Santri</th>
                        <th>FQH</th>
                        <th>AQD</th>
                        <th>ARB</th>
                        <th>MTK</th>
                        <th>THF</th>
                        <th>Jumlah</th>
                        <th>Rata-rata</th>
                        <th>S/I/A</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ledger_rows as $row)
                        <tr>
                            <td class="font-bold text-primary">#{{ $row['rank'] }}</td>
                            <td class="font-mono text-xs">{{ $row['nis'] }}</td>
                            <td class="font-medium">{{ $row['name'] }}</td>
                            <td>{{ $row['fqh'] }}</td>
                            <td>{{ $row['aqd'] }}</td>
                            <td>{{ $row['arb'] }}</td>
                            <td>{{ $row['mtk'] }}</td>
                            <td>{{ $row['thf'] }}</td>
                            <td class="font-semibold">{{ $row['total'] }}</td>
                            <td class="font-semibold">{{ $row['avg'] }}</td>
                            <td>{{ $row['sia'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>
        </x-ui.card>

        <x-ui.card title="Pratinjau Lembar Rapor Santri (Model rp1 & rp2)" subtitle="Contoh tampilan isi rapor per santri">
            <div class="grid gap-3 rounded-box border border-base-300 bg-base-200/40 p-3 sm:grid-cols-4">
                <div>
                    <p class="text-xs text-base-content/60">Nama Santri</p>
                    <p class="text-sm font-semibold">{{ $preview_student['name'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-base-content/60">NIS / NISN</p>
                    <p class="text-sm font-medium">{{ $preview_student['nis'] }} / {{ $preview_student['nisn'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-base-content/60">Kelas / Semester</p>
                    <p class="text-sm font-medium">{{ $preview_student['classroom'] }} • {{ $period }}</p>
                </div>
                <div>
                    <p class="text-xs text-base-content/60">Peringkat Kelas</p>
                    <p class="text-sm font-semibold text-primary">{{ $preview_student['rank'] }}</p>
                </div>
            </div>

            <x-ui.table>
                <thead>
                    <tr>
                        <th>Bidang Kajian</th>
                        <th>Mata Pelajaran</th>
                        <th>KKM</th>
                        <th>Nilai Angka</th>
                        <th>Nilai Huruf</th>
                        <th>Predikat</th>
                        <th>Rata Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($preview_student['scores'] as $score)
                        <tr>
                            <td class="text-xs text-base-content/70">{{ $score['category'] }}</td>
                            <td class="font-medium">{{ $score['subject'] }}</td>
                            <td>{{ $score['kkm'] }}</td>
                            <td class="font-bold">{{ $score['score'] }}</td>
                            <td class="text-xs">{{ $score['words'] }}</td>
                            <td><x-ui.badge variant="primary" size="xs">{{ $score['predicate'] }}</x-ui.badge></td>
                            <td>{{ $score['class_avg'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </x-ui.table>

            <div class="grid gap-4 lg:grid-cols-2">
                <x-ui.table>
                    <thead>
                        <tr>
                            <th>Aspek Kepribadian</th>
                            <th>Nilai</th>
                            <th>Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($preview_student['personalities'] as $personality)
                            <tr>
                                <td>{{ $personality['aspect'] }}</td>
                                <td class="font-semibold">{{ $personality['score'] }}</td>
                                <td>{{ $personality['predicate'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </x-ui.table>

                <div class="space-y-3 rounded-box border border-base-300 p-3 text-sm">
                    <div>
                        <p class="text-xs font-semibold text-base-content/70">Ekstrakurikuler</p>
                        @foreach ($preview_student['extracurriculars'] as $ekskul)
                            <p class="mt-1 text-xs">{{ $ekskul['name'] }} — Nilai {{ $ekskul['score'] }} ({{ $ekskul['predicate'] }})</p>
                        @endforeach
                    </div>
                    <div class="border-t border-base-300 pt-2">
                        <p class="text-xs font-semibold text-base-content/70">Ketidakhadiran</p>
                        <p class="mt-1 text-xs">
                            Sakit: {{ $preview_student['attendance']['sick'] }} hari •
                            Izin: {{ $preview_student['attendance']['permission'] }} hari •
                            Tanpa Keterangan: {{ $preview_student['attendance']['absent'] }} hari
                        </p>
                    </div>
                    <div class="border-t border-base-300 pt-2">
                        <p class="text-xs font-semibold text-base-content/70">Catatan Wali Kelas</p>
                        <p class="mt-1 text-xs text-base-content/80">{{ $preview_student['homeroom_note'] }}</p>
                    </div>
                </div>
            </div>
        </x-ui.card>
    </div>
</x-layouts::app>
