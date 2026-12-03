<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Leger Nilai — {{ $classroom?->name ?? 'Kelas' }}</title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        body { font-family: "Times New Roman", Times, serif; color: #111; font-size: 9.5pt; margin: 0; }
        .no-print { background: #f3f4f6; padding: 10px 16px; border-bottom: 1px solid #d1d5db; display: flex; justify-content: space-between; align-items: center; font-family: sans-serif; font-size: 13px; }
        .btn-print { background: #0f766e; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .sheet { padding: 8px; }
        .header { text-align: center; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 12pt; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 9.5pt; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 4px 5px; }
        th { background: #f3f4f6; text-align: center; }
        .center { text-align: center; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <span>Leger Nilai Kelas {{ $classroom?->name }}</span>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <div class="header">
            <h2>LEGER NILAI RAPOR — {{ $school->name }}</h2>
            <p>Kelas: {{ $classroom?->name }} • Wali Kelas: {{ $classroom?->homeroomTeacher?->name ?? '-' }} • Periode: {{ $activePeriod?->label() }}</p>
        </div>

        <table>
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
                        <td class="center"><strong>{{ $row['rank'] }}</strong></td>
                        <td class="center">{{ $row['student']->nis }}</td>
                        <td>{{ $row['student']->name }}</td>
                        @foreach ($assignments as $assignment)
                            <td class="center">{{ $row['scores_by_assignment'][$assignment->id] ?? '-' }}</td>
                        @endforeach
                        <td class="center"><strong>{{ $row['total'] }}</strong></td>
                        <td class="center">{{ $row['avg'] }}</td>
                        <td class="center">{{ $row['sia'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
