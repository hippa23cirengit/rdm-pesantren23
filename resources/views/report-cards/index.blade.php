<x-layouts::app title="Leger & Cetak Rapor">
    <div class="space-y-4">
        @if ($classroom === null || $activePeriod === null)
            <x-ui.card title="Leger & Cetak Rapor">
                <x-ui.alert variant="warning">Belum ada rombel atau periode akademik aktif untuk menampilkan leger dan rapor.</x-ui.alert>
            </x-ui.card>
        @else
            <x-ui.card :title="'Cetak Massal & Daftar Rapor Santri — ' . $classroom->name" :subtitle="'Periode ' . $activePeriod->label() . ' • Titimangsa: ' . ($activePeriod->report_place ?? 'Cirengit') . ', ' . ($activePeriod->report_date?->translatedFormat('d F Y') ?? 'Belum diatur')">
                <x-slot:actions>
                    <x-ui.button :href="route('report-cards.print.covers', $classroom)" target="_blank" variant="secondary" size="xs" outline>Cetak Sampul Massal</x-ui.button>
                    <x-ui.button :href="route('report-cards.print.biodata', $classroom)" target="_blank" variant="secondary" size="xs" outline>Cetak Biodata Massal</x-ui.button>
                    <x-ui.button :href="route('report-cards.print.ledger', $classroom)" target="_blank" variant="secondary" size="xs" outline>Leger PDF</x-ui.button>
                    <x-ui.button :href="route('report-cards.export.ledger', $classroom)" variant="secondary" size="xs" outline>Leger Excel (.xlsx)</x-ui.button>
                    <x-ui.button :href="route('report-cards.print.batch', $classroom)" target="_blank" variant="primary" size="xs">Cetak Semua Rapor (Batch)</x-ui.button>
                </x-slot:actions>

                <form method="GET" action="{{ route('report-cards.index') }}" class="flex flex-wrap items-end gap-3">
                    <div class="w-full max-w-xs">
                        <x-ui.select label="Pilih Rombel" name="kelas">
                            @foreach ($classrooms as $item)
                                <option value="{{ $item->id }}" @selected($item->id === $classroom->id)>
                                    {{ $item->name }} (Kelas {{ $item->grade_level }})
                                </option>
                            @endforeach
                        </x-ui.select>
                    </div>
                    <x-ui.button type="submit" variant="neutral" size="sm">Tampilkan Rombel</x-ui.button>
                </form>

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
                        @forelse ($packets as $packet)
                            @php($student = $packet['student'])
                            <tr>
                                <td class="font-mono text-xs">{{ $student->nisn ?? $student->nis }}</td>
                                <td class="font-medium">{{ $student->name }}</td>
                                <td>{{ $student->gender }}</td>
                                <td class="text-xs text-base-content/70">{{ $student->birthLabel() }}</td>
                                <td>
                                    <div class="flex flex-wrap gap-1">
                                        <x-ui.button :href="route('report-cards.index', ['kelas' => $classroom->id, 'santri' => $student->id])" variant="ghost" size="xs">Pratinjau</x-ui.button>
                                        <x-ui.button :href="route('report-cards.print.covers', ['classroom' => $classroom, 'santri' => $student->id])" target="_blank" variant="ghost" size="xs">Sampul</x-ui.button>
                                        <x-ui.button :href="route('report-cards.print.biodata', ['classroom' => $classroom, 'santri' => $student->id])" target="_blank" variant="ghost" size="xs">Biodata</x-ui.button>
                                        <x-ui.button :href="route('report-cards.print.student', $student)" target="_blank" variant="primary" size="xs" outline>Rapor Nilai</x-ui.button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-sm text-base-content/60">Belum ada santri aktif pada rombel ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-ui.table>
            </x-ui.card>

            <x-ui.card :title="'Leger Nilai Kelas — ' . $classroom->name" subtitle="Rekap nilai seluruh santri dan peringkat otomatis">
                <x-ui.table zebra>
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>NIS</th>
                            <th>Nama Santri</th>
                            @foreach ($assignments as $assignment)
                                <th title="{{ $assignment->subject?->name }}">{{ $assignment->subject?->code }}</th>
                            @endforeach
                            <th>Jumlah</th>
                            <th>Rata-rata</th>
                            <th>S/I/A</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ledgerRows as $row)
                            <tr>
                                <td class="font-bold text-primary">#{{ $row['rank'] }}</td>
                                <td class="font-mono text-xs">{{ $row['student']->nis }}</td>
                                <td class="font-medium">{{ $row['student']->name }}</td>
                                @foreach ($assignments as $assignment)
                                    <td>{{ $row['scores_by_assignment'][$assignment->id] ?? '—' }}</td>
                                @endforeach
                                <td class="font-semibold">{{ $row['total'] }}</td>
                                <td class="font-semibold">{{ $row['avg'] }}</td>
                                <td>{{ $row['sia'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 6 + $assignments->count() }}" class="text-center text-sm text-base-content/60">Belum ada data leger.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </x-ui.table>
            </x-ui.card>

            @if ($previewPacket !== null)
                <x-ui.card title="Pratinjau Lembar Rapor Santri" subtitle="Tampilan data rapor langsung dari database">
                    <div class="grid gap-3 rounded-box border border-base-300 bg-base-200/40 p-3 sm:grid-cols-4">
                        <div>
                            <p class="text-xs text-base-content/60">Nama Santri</p>
                            <p class="text-sm font-semibold">{{ $previewPacket['student']->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">NIS / NISN</p>
                            <p class="text-sm font-medium">{{ $previewPacket['student']->nis }} / {{ $previewPacket['student']->nisn ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Kelas / Semester</p>
                            <p class="text-sm font-medium">{{ $classroom->name }} • {{ $activePeriod->label() }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/60">Peringkat Kelas</p>
                            <p class="text-sm font-semibold text-primary">{{ $previewPacket['rank_label'] }}</p>
                        </div>
                    </div>

                    <x-ui.table>
                        <thead>
                            <tr>
                                <th>Kelompok</th>
                                <th>Mata Pelajaran</th>
                                <th>KKM</th>
                                <th>Nilai Angka</th>
                                <th>Nilai Huruf</th>
                                <th>Predikat</th>
                                <th>Rata Kelas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($previewPacket['scores'] as $score)
                                <tr>
                                    <td class="text-xs text-base-content/70">{{ $score['group'] }}</td>
                                    <td class="font-medium">{{ $score['subject'] }}</td>
                                    <td>{{ $score['kkm'] }}</td>
                                    <td class="font-bold">{{ $score['score'] ?? '—' }}</td>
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
                                @foreach ($previewPacket['personalities'] as $personality)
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
                                @forelse ($previewPacket['extracurriculars'] as $ekskul)
                                    <p class="mt-1 text-xs">{{ $ekskul['name'] }} — Nilai {{ $ekskul['score'] }} ({{ $ekskul['predicate'] }})</p>
                                @empty
                                    <p class="mt-1 text-xs text-base-content/60">Tidak ada catatan ekstrakurikuler.</p>
                                @endforelse
                            </div>
                            <div class="border-t border-base-300 pt-2">
                                <p class="text-xs font-semibold text-base-content/70">Ketidakhadiran</p>
                                <p class="mt-1 text-xs">
                                    Sakit: {{ $previewPacket['attendance']['sick'] }} hari •
                                    Izin: {{ $previewPacket['attendance']['permission'] }} hari •
                                    Tanpa Keterangan: {{ $previewPacket['attendance']['absent'] }} hari
                                </p>
                            </div>
                            <div class="border-t border-base-300 pt-2">
                                <p class="text-xs font-semibold text-base-content/70">Catatan Wali Kelas</p>
                                <p class="mt-1 text-xs text-base-content/80">{{ $previewPacket['homeroom_note'] }}</p>
                            </div>
                        </div>
                    </div>
                </x-ui.card>
            @endif
        @endif
    </div>
</x-layouts::app>
