<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @include('pdf.partials.document-title', ['documentType' => 'Nilai Rapor', 'period' => $activePeriod ?? null])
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
        <span>Cetak Lembar Nilai Rapor F4 ({{ $packets->count() }} santri)</span>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    @if ($activePeriod?->show_watermark && $activePeriod->watermark_text)
        <div class="watermark">{{ $activePeriod->watermark_text }}</div>
    @endif

    @foreach ($packets as $packet)
        @php($student = $packet['student'])
        @php($groupedScores = $packet['scores']->groupBy('group'))
        <div class="sheet {{ ! $loop->last ? 'page-break' : '' }}">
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
                        <th style="width: 6%;">No</th>
                        <th style="width: 78%;">Mata Pelajaran</th>
                        <th style="width: 16%;">Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($groupedScores as $groupName => $items)
                        <tr>
                            <td class="text-center" rowspan="{{ $items->count() + 1 }}" style="vertical-align: top;">{{ $loop->iteration }}</td>
                            <td class="font-bold">{{ $groupName }}</td>
                            <td></td>
                        </tr>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ chr(64 + $loop->iteration) }}. {{ $item['subject'] }}</td>
                                <td class="text-center font-bold">{{ $item['score'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                    <tr>
                        <td colspan="2" class="font-bold">Jumlah</td>
                        <td class="text-center font-bold">{{ $packet['total_score'] }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" class="font-bold">Rata-rata</td>
                        <td class="text-center font-bold">{{ number_format((float) $packet['avg_score'], 1) }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" class="font-bold">Peringkat</td>
                        <td class="text-center font-bold">{{ $packet['show_rank'] ? $packet['rank_label'] : '-' }}</td>
                    </tr>
                </tbody>
            </table>

            <table class="signatures">
                <tr>
                    <td style="width: 55%; padding-left: 24px;">
                        {{ $school->printSetting('print_sign_intro') }}<br>
                        {{ $school->printSetting('print_headmaster_label') }}
                        <div class="sign-space"></div>
                        <strong>{{ $school->mudir ?? '....................................' }}</strong><br>
                        {{ $idPrefix }} {{ $school->mudir_nip ?: '-' }}
                    </td>
                    <td style="width: 45%;">
                        {{ $reportPlace }}, {{ $formattedDate }}<br>
                        {{ $school->printSetting('print_homeroom_label') }}
                        <div class="sign-space"></div>
                        <strong>{{ $classroom?->homeroomTeacher?->name ?? '....................................' }}</strong><br>
                        {{ $idPrefix }} {{ $classroom?->homeroomTeacher?->nuptk ?: '-' }}
                    </td>
                </tr>
            </table>

            <div class="sheet-footer">
                <span>{{ $classroom?->name ?? 'MTs' }} _ {{ strtoupper($student->name) }} _ {{ $student->nisn ?? $student->nis }}</span>
                <span>Halaman 1</span>
            </div>
        </div>
    @endforeach
</body>
</html>
