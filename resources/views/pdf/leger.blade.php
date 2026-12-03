<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Leger Nilai — {{ $classroom?->name ?? 'Kelas' }}</title>
    @include('pdf.partials.f4-styles', ['landscape' => true])
</head>
<body>
    <div class="no-print">
        <span>Leger Nilai F4 Landscape — Kelas {{ $classroom?->name }}</span>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        @include('pdf.partials.kop-surat')

        <div class="doc-title" style="margin-bottom: 4px;">LEGER NILAI RAPOR — {{ strtoupper($classroom?->name ?? '') }}</div>
        <p class="text-center" style="margin: 0 0 10px; font-size: 9pt;">
            Wali Kelas: {{ $classroom?->homeroomTeacher?->name ?? '-' }} • Periode: {{ $activePeriod?->label() }}
        </p>

        <table class="grid">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>NIS</th>
                    <th>Nama Santri</th>
                    @foreach ($assignments as $assignment)
                        <th>{{ $assignment->subject?->code }}</th>
                    @endforeach
                    <th>Jumlah</th>
                    <th>Rata</th>
                    <th>S/I/A</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ledgerRows as $row)
                    <tr>
                        <td class="text-center font-bold">{{ $row['rank'] }}</td>
                        <td class="text-center">{{ $row['student']->nis }}</td>
                        <td>{{ $row['student']->name }}</td>
                        @foreach ($assignments as $assignment)
                            <td class="text-center">{{ $row['scores_by_assignment'][$assignment->id] ?? '-' }}</td>
                        @endforeach
                        <td class="text-center font-bold">{{ $row['total'] }}</td>
                        <td class="text-center">{{ $row['avg'] }}</td>
                        <td class="text-center">{{ $row['sia'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
