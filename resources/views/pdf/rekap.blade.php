<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @include('pdf.partials.document-title', ['documentType' => 'Rekap Hasil Belajar'])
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
        <span>Cetak Rekap Hasil Belajar F4</span>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    @foreach ($packets as $packet)
        @php($student = $packet['student'])
        @php($recapRows = collect($recap['rows'] ?? [])->groupBy('group'))
        @php($totals = $recap['column_totals'] ?? [])
        <div class="sheet {{ ! $loop->last ? 'page-break' : '' }}">
            @include('pdf.partials.kop-surat')

            <table class="meta">
                <tr>
                    <td style="width: 13%;">NAMA</td><td style="width: 2%;">:</td><td style="width: 41%;" class="font-bold">{{ strtoupper($student->name) }}</td>
                    <td style="width: 14%;">Madrasah</td><td style="width: 2%;">:</td><td style="width: 28%;">{{ $kopLines['line2'] }}</td>
                </tr>
                <tr>
                    <td>NIS</td><td>:</td><td>{{ $student->nis ?: '-' }}</td>
                    <td>NISN</td><td>:</td><td>{{ $student->nisn ?? '-' }}</td>
                </tr>
            </table>

            <div class="doc-title">{{ $school->printSetting('print_recap_title') }}</div>

            <table class="grid">
                <thead>
                    <tr>
                        <th colspan="2" rowspan="2" style="width: 44%;">Mata Pelajaran</th>
                        <th colspan="2">VII</th>
                        <th colspan="2">VIII</th>
                        <th colspan="2">IX</th>
                        <th rowspan="2" style="width: 8%;">Rata-rata</th>
                    </tr>
                    <tr>
                        <th style="width: 8%;">Ganjil</th>
                        <th style="width: 8%;">Genap</th>
                        <th style="width: 8%;">Ganjil</th>
                        <th style="width: 8%;">Genap</th>
                        <th style="width: 8%;">Ganjil</th>
                        <th style="width: 8%;">Genap</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recapRows as $groupName => $items)
                        <tr>
                            <td class="text-center" rowspan="{{ $items->count() + 1 }}" style="width: 5%; vertical-align: top;">{{ $loop->iteration }}</td>
                            <td class="font-bold">{{ $groupName }}</td>
                            <td></td><td></td><td></td><td></td><td></td><td></td><td></td>
                        </tr>
                        @foreach ($items as $item)
                            @php($scores = $item['scores'] ?? [])
                            <tr>
                                <td>{{ chr(64 + $loop->iteration) }}. {{ $item['name'] }}</td>
                                <td class="text-center">{{ $scores['VII_ganjil'] ?? '-' }}</td>
                                <td class="text-center">{{ $scores['VII_genap'] ?? '-' }}</td>
                                <td class="text-center">{{ $scores['VIII_ganjil'] ?? '-' }}</td>
                                <td class="text-center">{{ $scores['VIII_genap'] ?? '-' }}</td>
                                <td class="text-center">{{ $scores['IX_ganjil'] ?? '-' }}</td>
                                <td class="text-center">{{ $scores['IX_genap'] ?? '-' }}</td>
                                <td class="text-center font-bold">{{ $item['avg'] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    @endforeach
                    <tr>
                        <td colspan="2" class="text-right font-bold">Jumlah</td>
                        <td class="text-center font-bold">{{ ($totals['VII_ganjil'] ?? 0) ?: '' }}</td>
                        <td class="text-center font-bold">{{ ($totals['VII_genap'] ?? 0) ?: '' }}</td>
                        <td class="text-center font-bold">{{ ($totals['VIII_ganjil'] ?? 0) ?: '' }}</td>
                        <td class="text-center font-bold">{{ ($totals['VIII_genap'] ?? 0) ?: '' }}</td>
                        <td class="text-center font-bold">{{ ($totals['IX_ganjil'] ?? 0) ?: '' }}</td>
                        <td class="text-center font-bold">{{ ($totals['IX_genap'] ?? 0) ?: '' }}</td>
                        <td class="text-center font-bold">{{ $recap['overall_total'] ?? 0 }}</td>
                    </tr>
                </tbody>
            </table>

            <table class="signatures">
                <tr>
                    <td style="width: 58%;"></td>
                    <td style="width: 42%;">
                        {{ $reportPlace }}, {{ $formattedDate }}<br>
                        {{ $school->printSetting('print_headmaster_label') }}
                        <div class="sign-space"></div>
                        <strong>{{ $school->mudir ?? '....................................' }}</strong><br>
                        {{ $idPrefix }} {{ $school->mudir_nip ?: '-' }}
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
