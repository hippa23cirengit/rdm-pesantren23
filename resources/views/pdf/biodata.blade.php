<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Biodata Santri — {{ $classroom?->name ?? 'MTs Persis 23' }}</title>
    <style>
        @page { size: A4 portrait; margin: 16mm 18mm; }
        body { font-family: "Times New Roman", Times, serif; color: #111; font-size: 11pt; margin: 0; line-height: 1.35; }
        .no-print { background: #f3f4f6; padding: 10px 16px; border-bottom: 1px solid #d1d5db; display: flex; justify-content: space-between; align-items: center; font-family: sans-serif; font-size: 13px; }
        .btn-print { background: #0f766e; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .sheet { max-width: 210mm; margin: 0 auto; padding: 8px; }
        h2 { text-align: center; font-size: 13.5pt; text-transform: uppercase; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 4px 6px; vertical-align: top; }
        .sign { margin-top: 24px; float: right; text-align: center; width: 45%; }
        .page-break { page-break-after: always; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <span>Cetak Biodata Rapor ({{ $packets->count() }} santri)</span>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    @foreach ($packets as $packet)
        @php($student = $packet['student'])
        <div class="sheet {{ ! $loop->last ? 'page-break' : '' }}">
            <h2>IDENTITAS PESERTA DIDIK</h2>
            <table>
                <tr><td style="width: 38%;">1. Nama Lengkap Santri</td><td>: <strong>{{ $student->name }}</strong></td></tr>
                <tr><td>2. Nomor Induk / NISN</td><td>: {{ $student->nis }} / {{ $student->nisn ?? '-' }}</td></tr>
                <tr><td>3. Tempat, Tanggal Lahir</td><td>: {{ $student->birthLabel() }}</td></tr>
                <tr><td>4. Jenis Kelamin</td><td>: {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                <tr><td>5. Agama</td><td>: {{ $student->religion ?? 'Islam' }}</td></tr>
                <tr><td>6. Status dalam Keluarga</td><td>: {{ $student->family_status ?? '-' }}</td></tr>
                <tr><td>7. Anak Ke</td><td>: {{ $student->birth_order ?? '-' }}</td></tr>
                <tr><td>8. Alamat Santri</td><td>: {{ $student->address ?? '-' }}</td></tr>
                <tr><td>9. Nomor Telepon</td><td>: {{ $student->phone ?? '-' }}</td></tr>
                <tr><td>10. Sekolah / Madrasah Asal</td><td>: {{ $student->origin_school ?? '-' }}</td></tr>
                <tr><td>11. Diterima di Madrasah Ini</td><td>: Kelas {{ $student->accepted_grade ?? ($classroom?->grade_level ?? '-') }}, Tanggal {{ $student->accepted_date?->translatedFormat('d F Y') ?? '-' }}</td></tr>
                <tr><td>12. Nama Orang Tua</td><td>:</td></tr>
                <tr><td style="padding-left: 22px;">a. Ayah</td><td>: {{ $student->father_name ?? '-' }}</td></tr>
                <tr><td style="padding-left: 22px;">b. Ibu</td><td>: {{ $student->mother_name ?? '-' }}</td></tr>
                <tr><td>13. Alamat Orang Tua</td><td>: {{ $student->parent_address ?? ($student->address ?? '-') }}</td></tr>
                <tr><td>14. Pekerjaan Orang Tua</td><td>:</td></tr>
                <tr><td style="padding-left: 22px;">a. Ayah</td><td>: {{ $student->father_job ?? '-' }}</td></tr>
                <tr><td style="padding-left: 22px;">b. Ibu</td><td>: {{ $student->mother_job ?? '-' }}</td></tr>
                <tr><td>15. Nama Wali</td><td>: {{ $student->guardian_name ?? '-' }}</td></tr>
                <tr><td>16. Pekerjaan Wali</td><td>: {{ $student->guardian_job ?? '-' }}</td></tr>
                <tr><td>17. Alamat Wali</td><td>: {{ $student->guardian_address ?? '-' }}</td></tr>
            </table>

            <div class="sign">
                <p>{{ $activePeriod?->report_place ?? 'Cirengit' }}, {{ $activePeriod?->report_date?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y') }}</p>
                <p>Mudir / Kepala Madrasah,</p>
                <div style="height: 54px;"></div>
                <p><strong>{{ $school->mudir ?? '....................................' }}</strong>@if ($school->mudir_nip)<br><span style="font-size: 9.5pt;">NIP. {{ $school->mudir_nip }}</span>@endif</p>
            </div>
            <div style="clear: both;"></div>
        </div>
    @endforeach
</body>
</html>
