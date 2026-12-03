<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Sampul Rapor — {{ $classroom?->name ?? 'MTs Persis 23' }}</title>
    <style>
        @page { size: A4 portrait; margin: 20mm; }
        body { font-family: "Times New Roman", Times, serif; color: #111; margin: 0; }
        .no-print { background: #f3f4f6; padding: 10px 16px; border-bottom: 1px solid #d1d5db; display: flex; justify-content: space-between; align-items: center; font-family: sans-serif; font-size: 13px; }
        .btn-print { background: #0f766e; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .cover { border: 3px double #111; padding: 36px 28px; min-height: 245mm; display: flex; flex-direction: column; justify-content: space-between; text-align: center; box-sizing: border-box; }
        .logo { width: 96px; height: 96px; object-fit: contain; margin: 0 auto 16px; }
        .name-box { border: 2px solid #111; padding: 14px 20px; margin: 18px auto; max-width: 82%; font-size: 14pt; font-weight: bold; text-transform: uppercase; }
        .page-break { page-break-after: always; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <span>Cetak Sampul Rapor ({{ $packets->count() }} santri)</span>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    @foreach ($packets as $packet)
        @php($student = $packet['student'])
        <div class="cover {{ ! $loop->last ? 'page-break' : '' }}">
            <div>
                <h2 style="margin: 0; font-size: 16pt; text-transform: uppercase;">RAPOR PESERTA DIDIK</h2>
                <h3 style="margin: 6px 0 0; font-size: 14pt;">MADRASAH TSANAWIYAH</h3>
                <p style="margin: 6px 0 0; font-size: 12pt;">{{ $school->name }}</p>
            </div>

            <div>
                <img src="{{ asset('images/Logo PPI 23.png') }}" alt="Logo Madrasah" class="logo" />
                <p style="font-size: 12pt; margin-bottom: 6px;">Nama Santri:</p>
                <div class="name-box">{{ $student->name }}</div>
                <p style="font-size: 11.5pt; margin-top: 10px;">NIS: <strong>{{ $student->nis }}</strong> • NISN: <strong>{{ $student->nisn ?? '-' }}</strong></p>
            </div>

            <div>
                <p style="margin: 0; font-weight: bold; font-size: 12pt;">{{ $school->name }}</p>
                <p style="margin: 4px 0 0; font-size: 10.5pt;">{{ $school->address ?? 'Cirengit' }}</p>
                <p style="margin: 4px 0 0; font-size: 10pt;">NSM: {{ $school->nsm ?? '-' }} • NPSN: {{ $school->npsn ?? '-' }}</p>
            </div>
        </div>
    @endforeach
</body>
</html>
