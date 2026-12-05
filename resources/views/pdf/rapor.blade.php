<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @include('pdf.partials.document-title', ['documentType' => 'Rapor', 'period' => $activePeriod ?? null])
    @include('pdf.partials.f4-styles')
</head>
<body>
    @php
        $kopLines = $school->resolvedKopLines();
        $formattedDate = $activePeriod?->report_date?->locale('id')->translatedFormat('d F Y') ?? now()->locale('id')->translatedFormat('d F Y');
        $reportPlace = $activePeriod?->report_place ?? 'Bandung';
        $idPrefix = $school->printSetting('print_id_prefix');
    @endphp

    <div class="no-print">
        <span>Cetak Rapor Siswa F4 ({{ $packets->count() }} santri • 2 halaman per santri)</span>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    @if ($activePeriod?->show_watermark && $activePeriod->watermark_text)
        <div class="watermark">{{ $activePeriod->watermark_text }}</div>
    @endif

    @foreach ($packets as $packet)
        @php($student = $packet['student'])
        @php($groupedScores = $packet['scores']->groupBy('group'))

        {{-- Halaman 1: Capaian Hasil Belajar --}}
        <div class="sheet page-break">
            @include('pdf.partials.kop-surat')

            <table class="meta">
                <tr>
                    <td style="width: 13%;">NAMA</td><td style="width: 2%;">:</td><td style="width: 47%;" class="font-bold">{{ strtoupper($student->name) }}</td>
                    <td style="width: 15%;">Kelas</td><td style="width: 2%;">:</td><td style="width: 21%;">{{ $classroom?->name }}</td>
                </tr>
                <tr>
                    <td>NIS / NISN</td><td>:</td><td>{{ $student->nis ?: '-' }} / {{ $student->nisn ?? '-' }}</td>
                    <td>Fase</td><td>:</td><td>{{ $school->printSetting('print_phase') }}</td>
                </tr>
                <tr>
                    <td>Madrasah</td><td>:</td><td>{{ $kopLines['line2'] }}</td>
                    <td>Semester</td><td>:</td><td>{{ ucfirst($activePeriod?->semester ?? 'Ganjil') }}</td>
                </tr>
                <tr>
                    <td>Alamat</td><td>:</td><td>{{ $kopLines['line3'] ?? '-' }}</td>
                    <td>Tahun Ajaran</td><td>:</td><td>{{ $activePeriod?->academic_year }}</td>
                </tr>
            </table>

            <div class="doc-title">{{ $school->printSetting('print_grades_title') }}</div>

            <table class="grid">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 31%;">Mata Pelajaran</th>
                        <th style="width: 11%;">Nilai Akhir</th>
                        <th style="width: 53%;">Capaian Kompetensi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($groupedScores as $groupName => $items)
                        <tr>
                            <td class="text-center" rowspan="{{ $items->count() + 1 }}" style="vertical-align: top;">{{ $loop->iteration }}</td>
                            <td class="font-bold">{{ $groupName }}</td>
                            <td></td>
                            <td></td>
                        </tr>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ chr(64 + $loop->iteration) }}. {{ $item['subject'] }}</td>
                                <td class="text-center font-bold">{{ $item['score'] ?? '-' }}</td>
                                <td style="font-size: 8.5pt;">{{ $item['competency'] ?: '-' }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                    <tr>
                        <td colspan="2" class="font-bold">Jumlah</td>
                        <td class="text-center font-bold">{{ $packet['total_score'] }}</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="font-bold">Rata-rata</td>
                        <td class="text-center font-bold">{{ number_format((float) $packet['avg_score'], 1) }}</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="font-bold">Peringkat</td>
                        <td class="text-center font-bold">{{ $packet['show_rank'] ? $packet['rank'] : '-' }}</td>
                        <td style="font-size: 8.5pt;">{{ $packet['show_rank'] ? 'Peringkat ' . $packet['rank_label'] : $packet['rank_label'] }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="sheet-footer">
                <span>{{ $classroom?->name ?? 'MTs' }} _ {{ strtoupper($student->name) }} _ {{ $student->nisn ?? $student->nis }}</span>
                <span>Halaman 1</span>
            </div>
        </div>

        {{-- Halaman 2: Ekstrakurikuler, Prestasi, Ketidakhadiran, Catatan, & Tanda Tangan --}}
        <div class="sheet {{ ! $loop->last ? 'page-break' : '' }}">
            <p class="section-heading">Ekstrakurikuler</p>
            <table class="grid">
                <thead>
                    <tr>
                        <th style="width: 6%;">No</th>
                        <th style="width: 34%;">Kegiatan Ekstrakurikuler</th>
                        <th style="width: 12%;">Nilai</th>
                        <th style="width: 48%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @php($ekskulRows = $packet['extracurriculars'])
                    @for ($i = 0; $i < max(2, $ekskulRows->count()); $i++)
                        @php($ekskul = $ekskulRows->get($i))
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $ekskul['name'] ?? '' }}</td>
                            <td class="text-center">{{ $ekskul ? ($ekskul['predicate'] ?? $ekskul['score']) : '' }}</td>
                            <td>{{ $ekskul['note'] ?? '' }}</td>
                        </tr>
                    @endfor
                </tbody>
            </table>

            <p class="section-heading">Prestasi</p>
            <table class="grid">
                <thead>
                    <tr>
                        <th style="width: 6%;">No</th>
                        <th style="width: 30%;">Jenis Prestasi</th>
                        <th style="width: 64%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @php($achRows = $packet['achievements'])
                    @for ($i = 0; $i < max(3, $achRows->count()); $i++)
                        @php($ach = $achRows->get($i))
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $ach?->type ?? '' }}</td>
                            <td>{{ $ach ? ($ach->title . ($ach->year ? ' (' . $ach->year . ')' : '')) : '' }}</td>
                        </tr>
                    @endfor
                </tbody>
            </table>

            <p class="section-heading">Ketidakhadiran</p>
            <table class="grid">
                <tr>
                    <td style="width: 35%;" class="font-bold">Sakit</td>
                    <td style="width: 12%;" class="text-center">{{ $packet['attendance']['sick'] }}</td>
                    <td style="width: 53%;">Hari</td>
                </tr>
                <tr>
                    <td class="font-bold">Izin</td>
                    <td class="text-center">{{ $packet['attendance']['permission'] }}</td>
                    <td>Hari</td>
                </tr>
                <tr>
                    <td class="font-bold">Alpa</td>
                    <td class="text-center">{{ $packet['attendance']['absent'] }}</td>
                    <td>Hari</td>
                </tr>
            </table>

            <p class="section-heading">Catatan {{ $school->printSetting('print_homeroom_label') }}</p>
            <div class="box-area">{{ $packet['homeroom_note'] }}</div>

            <p class="section-heading">Tanggapan {{ $school->printSetting('print_parent_label') }}</p>
            <div class="box-area" style="min-height: 52px;"></div>

            <table class="signatures" style="margin-top: 22px;">
                <tr>
                    <td style="width: 55%; padding-left: 24px;">
                        {{ $school->printSetting('print_parent_label') }}
                        <div class="sign-space"></div>
                        ______________________________
                    </td>
                    <td style="width: 45%;">
                        {{ $reportPlace }}, {{ $formattedDate }}<br>
                        {{ $school->printSetting('print_homeroom_label') }}
                        <div class="sign-space"></div>
                        <strong>{{ $classroom?->homeroomTeacher?->name ?? '....................................' }}</strong><br>
                        {{ $idPrefix }} {{ $classroom?->homeroomTeacher?->nuptk ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 18px; padding-left: 36%;">
                        {{ $school->printSetting('print_sign_intro') }}<br>
                        {{ $school->printSetting('print_headmaster_label') }}
                        <div class="sign-space"></div>
                        <strong>{{ $school->mudir ?? '....................................' }}</strong><br>
                        {{ $idPrefix }} {{ $school->mudir_nip ?: '-' }}
                    </td>
                </tr>
            </table>

            <div class="sheet-footer">
                <span>{{ $classroom?->name ?? 'MTs' }} _ {{ strtoupper($student->name) }} _ {{ $student->nisn ?? $student->nis }}</span>
                <span>Halaman 2</span>
            </div>
        </div>
    @endforeach
</body>
</html>
