<x-layouts::app title="Cetak Rapor Siswa">
    <div class="space-y-4">
        @if ($classroom === null || $activePeriod === null)
            <x-ui.card title="Cetak Rapor Siswa" icon="assignment">
                <x-ui.alert variant="warning">Belum ada rombel atau periode akademik aktif untuk menampilkan leger dan cetak rapor.</x-ui.alert>
            </x-ui.card>
        @else
            <x-ui.card
                title="Cetak Rapor Siswa"
                :subtitle="'Master Data • ' . $classroom->name . ' (' . $activePeriod->label() . ') • Titimangsa: ' . ($activePeriod->report_place ?? 'Bandung') . ', ' . ($activePeriod->report_date?->locale('id')->translatedFormat('d F Y') ?? 'Belum diatur')"
                icon="assignment"
            >
                <x-slot:actions>
                    <div class="flex flex-wrap items-center gap-1.5">
                        @can('academic.settings.manage')
                            <x-ui.button :href="route('report-cards.settings')" variant="ghost" size="xs" icon="settings">Pengaturan Cetak</x-ui.button>
                        @endcan
                        <x-ui.button :href="route('report-cards.print.batch', $classroom)" target="_blank" variant="primary" size="xs" icon="print">Semua Rapor</x-ui.button>
                        <x-ui.button :href="route('report-cards.print.scores', $classroom)" target="_blank" variant="info" size="xs" icon="print">Semua Nilai</x-ui.button>
                        <x-ui.button :href="route('report-cards.print.covers', $classroom)" target="_blank" variant="warning" size="xs" icon="print">Sampul</x-ui.button>
                        <x-ui.button :href="route('report-cards.print.biodata', $classroom)" target="_blank" variant="neutral" size="xs" icon="print">Identitas</x-ui.button>
                        <x-ui.button :href="route('report-cards.print.ledger', $classroom)" target="_blank" variant="error" size="xs" icon="print">Legger PDF</x-ui.button>
                        <x-ui.button :href="route('report-cards.export.ledger', $classroom)" variant="success" size="xs" icon="download">Legger Excel</x-ui.button>
                    </div>
                </x-slot:actions>

                @if ($isViewingArchive ?? false)
                    <x-ui.alert variant="info">
                        Mode <strong>Arsip Rapor ({{ $activePeriod->label() }})</strong>: data ditampilkan hanya baca untuk keperluan melihat dan mencetak ulang rapor periode sebelumnya.
                    </x-ui.alert>
                @endif

                @if (($unsubmittedSubjects ?? collect())->isNotEmpty())
                    <x-ui.alert variant="warning">
                        Masih ada <strong>{{ $unsubmittedSubjects->count() }}</strong> mata pelajaran pada rombel ini yang belum dikirim/dikunci guru pengampu ({{ $unsubmittedSubjects->implode(', ') }}). Nilai pada rapor masih bersifat sementara.
                    </x-ui.alert>
                @endif

                <form method="GET" action="{{ route('report-cards.index') }}" class="grid gap-3 md:grid-cols-12 md:items-end">
                    @if (($periods ?? collect())->count() > 1)
                        <div class="md:col-span-3">
                            <x-ui.select label="Periode Rapor" name="periode" onchange="this.form.submit()">
                                @foreach ($periods as $periodOption)
                                    <option value="{{ $periodOption->id }}" @selected($periodOption->id === $activePeriod->id)>
                                        {{ $periodOption->label() }}{{ $periodOption->is_active ? ' (Aktif)' : ' (Arsip)' }}
                                    </option>
                                @endforeach
                            </x-ui.select>
                        </div>
                    @endif
                    <div class="md:col-span-2">
                        <x-ui.select label="Tingkat" name="tingkat" onchange="this.form.submit()">
                            @foreach ($gradeLevels as $level)
                                <option value="{{ $level }}" @selected($level === $selectedGradeLevel)>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    </div>
                    <div class="md:col-span-3">
                        <x-ui.select label="Kelas" name="kelas" onchange="this.form.submit()">
                            @foreach ($filteredClassrooms as $item)
                                <option value="{{ $item->id }}" @selected($item->id === $classroom->id)>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    </div>
                    <div class="{{ ($periods ?? collect())->count() > 1 ? 'md:col-span-2' : 'md:col-span-4' }}">
                        <x-ui.input label="Cari Santri" name="q" :value="$search" placeholder="Nama, NIS, atau NISN..." />
                    </div>
                    <div class="flex gap-2 md:col-span-2">
                        <x-ui.button type="submit" variant="neutral" size="sm" icon="search">Cari</x-ui.button>
                        @if ($search !== '')
                            <x-ui.button :href="route('report-cards.index', ['periode' => $activePeriod->id, 'tingkat' => $selectedGradeLevel, 'kelas' => $classroom->id])" variant="ghost" size="sm">Reset</x-ui.button>
                        @endif
                    </div>
                </form>

                <x-ui.table zebra>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th>L/P</th>
                            <th>TTL</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($filteredPackets as $packet)
                            @php($student = $packet['student'])
                            <tr>
                                <td class="font-mono text-xs">{{ $loop->iteration }}</td>
                                <td class="font-mono text-xs">{{ $student->nisn ?? $student->nis }}</td>
                                <td class="font-medium">{{ $student->name }}</td>
                                <td>{{ $student->gender }}</td>
                                <td class="text-xs text-base-content/70">{{ $student->birthLabel() }}</td>
                                <td>
                                    <div class="flex flex-wrap items-center gap-1">
                                        <x-ui.button :href="route('report-cards.print.scores', ['classroom' => $classroom, 'santri' => $student->id])" target="_blank" variant="error" size="xs">Nilai</x-ui.button>
                                        <x-ui.button :href="route('report-cards.print.student', ['student' => $student, 'periode' => $activePeriod->id])" target="_blank" variant="info" size="xs">Rapor</x-ui.button>
                                        <x-ui.button :href="route('report-cards.print.recap', ['student' => $student, 'periode' => $activePeriod->id])" target="_blank" variant="primary" size="xs">Rekap</x-ui.button>

                                        <x-ui.dropdown id="aksi-rapor-{{ $student->id }}" label="Lainnya" variant="warning" size="xs">
                                            <li>
                                                <a href="{{ route('report-cards.print.covers', ['classroom' => $classroom, 'santri' => $student->id]) }}" target="_blank">Sampul</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('report-cards.print.biodata', ['classroom' => $classroom, 'santri' => $student->id]) }}" target="_blank">Identitas</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('report-cards.print.attachment', ['student' => $student, 'periode' => $activePeriod->id]) }}" target="_blank">Lampiran</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('report-cards.index', ['periode' => $activePeriod->id, 'tingkat' => $selectedGradeLevel, 'kelas' => $classroom->id, 'santri' => $student->id, 'q' => $search]) }}">Pratinjau Web</a>
                                            </li>
                                        </x-ui.dropdown>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-sm text-base-content/60">Tidak ada santri aktif yang cocok pada rombel ini.</td>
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
                                <td class="font-mono text-xs">{{ $row['student']->nis ?? '—' }}</td>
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
                            <p class="text-sm font-medium">{{ $previewPacket['student']->nis ?? '—' }} / {{ $previewPacket['student']->nisn ?? '—' }}</p>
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
