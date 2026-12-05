<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @include('pdf.partials.document-title', ['documentType' => 'LEGER NILAI RAPOR', 'packets' => null, 'period' => $activePeriod ?? null])
    @include('pdf.partials.f4-styles', ['landscape' => true])
    <style>
        .ledger-sheet {
            min-height: auto;
            padding-bottom: 14mm;
        }
        .ledger-grid {
            font-size: 8.5pt;
        }
        .ledger-grid th,
        .ledger-grid td {
            padding: 3px 5px;
        }
        .ledger-kkm-note {
            margin: 0 0 6px;
            font-size: 9pt;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .score-below-kkm {
            color: #b91c1c;
            font-weight: 700;
            text-decoration: underline;
        }
        .ledger-end-footer {
            margin-top: 16px;
            padding-top: 6px;
            border-top: 1px solid #cbd5e1;
            display: flex;
            justify-content: space-between;
            font-size: 8.5pt;
            color: #334155;
        }
    </style>
</head>
<body>
    @php
        $kopLines = $school->resolvedKopLines();
        $formattedDate = $activePeriod?->report_date?->locale('id')->translatedFormat('d F Y') ?? now()->locale('id')->translatedFormat('d F Y');
        $reportPlace = $school->resolvePrintReportPlace($activePeriod);
        $idPrefix = $school->printSetting('print_id_prefix');

        $sortedLedgerRows = $ledgerRows
            ->sortBy(static fn (array $row): string => mb_strtolower($row['student']->name))
            ->values();

        $subjectColumns = [];
        foreach ($assignments as $assignment) {
            $groupId = (int) ($assignment->subject?->subject_group_id ?? 0);
            $groupName = $assignment->subject?->group?->name ?? 'Lainnya';
            $lastIndex = count($subjectColumns) - 1;

            if ($lastIndex >= 0 && $subjectColumns[$lastIndex]['group_id'] === $groupId) {
                $subjectColumns[$lastIndex]['items']->push($assignment);
            } else {
                $subjectColumns[] = [
                    'group_id' => $groupId,
                    'group_name' => $groupName,
                    'items' => collect([$assignment]),
                ];
            }
        }

        $hasGroupedHeaders = collect($subjectColumns)->contains(static fn (array $col): bool => $col['items']->count() > 1);
        $kkmValues = $assignments->map(static fn ($a): int => (int) ($a->subject?->kkmForGrade($classroom?->grade_level) ?? 75))->unique()->values();
        $kkmLabel = match (true) {
            $kkmValues->isEmpty() => 'KKM = 75',
            $kkmValues->count() === 1 => 'KKTP / KKM = '.$kkmValues->first(),
            default => 'KKTP / KKM = '.$kkmValues->min().'–'.$kkmValues->max(),
        };

        $subjectAverages = [];
        foreach ($assignments as $assignment) {
            $scores = $sortedLedgerRows
                ->map(static fn (array $row) => $row['scores_by_assignment'][$assignment->id] ?? null)
                ->filter(static fn ($v): bool => $v !== null);

            $subjectAverages[$assignment->id] = $scores->isNotEmpty()
                ? number_format($scores->avg(), 1)
                : '-';
        }
    @endphp

    <div class="no-print">
        <span>Legger Kelas F4 Landscape — {{ $classroom?->name }} ({{ $sortedLedgerRows->count() }} santri)</span>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet ledger-sheet">
        @include('pdf.partials.kop-surat')

        <table class="meta" style="margin-bottom: 6px;">
            <tr>
                <td style="width: 11%;">Kelas</td>
                <td style="width: 2%;">:</td>
                <td style="width: 55%;">{{ $classroom?->name }}</td>
                <td style="width: 14%;">Tahun Pelajaran</td>
                <td style="width: 2%;">:</td>
                <td style="width: 16%;">{{ $activePeriod?->academic_year }}</td>
            </tr>
            <tr>
                <td>Madrasah</td>
                <td>:</td>
                <td>{{ $kopLines['line2'] }}</td>
                <td>Semester</td>
                <td>:</td>
                <td>{{ ucfirst($activePeriod?->semester ?? 'Ganjil') }}</td>
            </tr>
        </table>

        <div class="doc-title" style="margin: 6px 0 6px;">LEGGER KELAS</div>

        <div class="ledger-kkm-note">
            <span>{{ $kkmLabel }}</span>
            <span style="font-weight: 400; font-size: 8.5pt;">Wali Kelas: {{ $classroom?->homeroomTeacher?->name ?? '-' }} • Angka bergaris bawah menandakan di bawah KKM</span>
        </div>

        <table class="grid ledger-grid">
            <thead>
                <tr>
                    <th @if ($hasGroupedHeaders) rowspan="2" @endif style="width: 28px;">No</th>
                    <th @if ($hasGroupedHeaders) rowspan="2" @endif style="text-align: left; min-width: 165px;">Nama</th>
                    @foreach ($subjectColumns as $column)
                        @if ($column['items']->count() > 1)
                            <th colspan="{{ $column['items']->count() }}">{{ $column['group_name'] }}</th>
                        @else
                            @php($singleAssignment = $column['items']->first())
                            <th @if ($hasGroupedHeaders) rowspan="2" @endif title="{{ $singleAssignment?->subject?->name }}">
                                {{ $singleAssignment?->subject?->code }}
                            </th>
                        @endif
                    @endforeach
                    <th @if ($hasGroupedHeaders) rowspan="2" @endif style="width: 44px;">TOTAL</th>
                    <th @if ($hasGroupedHeaders) rowspan="2" @endif style="width: 38px;">RATA</th>
                    <th @if ($hasGroupedHeaders) rowspan="2" @endif style="width: 34px;">RANK</th>
                    <th @if ($hasGroupedHeaders) rowspan="2" @endif style="width: 44px;">S/I/A</th>
                </tr>
                @if ($hasGroupedHeaders)
                    <tr>
                        @foreach ($subjectColumns as $column)
                            @if ($column['items']->count() > 1)
                                @foreach ($column['items'] as $assignment)
                                    <th title="{{ $assignment->subject?->name }}">{{ $assignment->subject?->code }}</th>
                                @endforeach
                            @endif
                        @endforeach
                    </tr>
                @endif
            </thead>
            <tbody>
                @forelse ($sortedLedgerRows as $row)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ strtoupper($row['student']->name) }}</td>
                        @foreach ($assignments as $assignment)
                            @php($score = $row['scores_by_assignment'][$assignment->id] ?? null)
                            @php($kkm = (int) ($assignment->subject?->kkmForGrade($classroom?->grade_level) ?? 75))
                            <td class="text-center {{ $score !== null && $score < $kkm ? 'score-below-kkm' : '' }}">
                                {{ $score ?? '-' }}
                            </td>
                        @endforeach
                        <td class="text-center font-bold">{{ $row['total'] }}</td>
                        <td class="text-center">{{ $row['avg'] }}</td>
                        <td class="text-center">{{ $row['rank'] }}</td>
                        <td class="text-center">{{ $row['sia'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 6 + $assignments->count() }}" class="text-center">Belum ada data santri aktif pada kelas ini.</td>
                    </tr>
                @endforelse
                @if ($sortedLedgerRows->isNotEmpty())
                    <tr style="background: #f8fafc;">
                        <td colspan="2" class="text-right font-bold">Rata-rata Kelas</td>
                        @foreach ($assignments as $assignment)
                            <td class="text-center font-bold">{{ $subjectAverages[$assignment->id] ?? '-' }}</td>
                        @endforeach
                        <td class="text-center font-bold">{{ number_format($sortedLedgerRows->avg('total'), 1) }}</td>
                        <td class="text-center font-bold">{{ number_format($sortedLedgerRows->avg('avg'), 1) }}</td>
                        <td colspan="2"></td>
                    </tr>
                @endif
            </tbody>
        </table>

        <table class="signatures" style="margin-top: 22px;">
            <tr>
                <td style="width: 65%; padding-left: 16px;">
                    {{ $school->printSetting('print_sign_intro') }}<br>
                    {{ $school->printSetting('print_headmaster_label') }}
                    <div class="sign-space"></div>
                    <strong>{{ $school->mudir ?? '....................................' }}</strong><br>
                    {{ $idPrefix }} {{ $school->mudir_nip ?: '-' }}
                </td>
                <td style="width: 35%;">
                    {{ $reportPlace }}, {{ $formattedDate }}<br>
                    {{ $school->printSetting('print_homeroom_label') }}:
                    <div class="sign-space"></div>
                    <strong>{{ $classroom?->homeroomTeacher?->name ?? '....................................' }}</strong><br>
                    {{ $idPrefix }} {{ $classroom?->homeroomTeacher?->nuptk ?: '-' }}
                </td>
            </tr>
        </table>

        <div class="ledger-end-footer">
            <span>LEGGER KELAS {{ strtoupper($classroom?->name ?? '') }}</span>
            <span>{{ $activePeriod?->label() }}</span>
        </div>
    </div>
</body>
</html>
