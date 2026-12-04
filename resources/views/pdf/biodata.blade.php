<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Identitas Peserta Didik — {{ $classroom?->name ?? $school->name }}</title>
    @include('pdf.partials.f4-styles')
    <style>
        .bio-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
            margin-top: 6px;
        }
        .bio-table td {
            padding: 3px 4px;
            vertical-align: top;
        }
        .bio-bottom {
            width: 100%;
            margin-top: 26px;
            border-collapse: collapse;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .photo-box {
            width: 28mm;
            height: 38mm;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 8.5pt;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    @php
        $formattedDate = $activePeriod?->report_date?->locale('id')->translatedFormat('d F Y') ?? '';
        $reportPlace = $activePeriod?->report_place ?? 'Bandung';
        $idPrefix = $school->printSetting('print_id_prefix');
    @endphp

    <div class="no-print">
        <span>Cetak Identitas Peserta Didik F4 ({{ $packets->count() }} santri)</span>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    @foreach ($packets as $packet)
        @php($student = $packet['student'])
        <div class="sheet {{ ! $loop->last ? 'page-break' : '' }}">
            @include('pdf.partials.kop-surat')

            <div class="doc-title">{{ $school->printSetting('print_biodata_title') }}</div>

            <table class="bio-table">
                <tr><td style="width: 5%;">1.</td><td style="width: 34%;">Nama Peserta Didik</td><td style="width: 2%;">:</td><td class="font-bold">{{ strtoupper($student->name) }}</td></tr>
                <tr><td>2.</td><td>NIS</td><td>:</td><td>{{ $student->nis ?: '-' }}</td></tr>
                <tr><td>3.</td><td>NISN</td><td>:</td><td>{{ $student->nisn ?? '-' }}</td></tr>
                <tr><td>4.</td><td>Tempat Tanggal Lahir</td><td>:</td><td>{{ $student->birthLabel() }}</td></tr>
                <tr><td>5.</td><td>Jenis Kelamin</td><td>:</td><td>{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                <tr><td>6.</td><td>Agama</td><td>:</td><td>{{ $student->religion ?? 'Islam' }}</td></tr>
                <tr><td>7.</td><td>Status dalam Keluarga</td><td>:</td><td>{{ $student->family_status ?? '-' }}</td></tr>
                <tr><td>8.</td><td>Anak ke</td><td>:</td><td>{{ $student->birth_order ?? '-' }}</td></tr>
                <tr><td>9.</td><td>Alamat Peserta Didik</td><td>:</td><td>{{ $student->address ?? '-' }}</td></tr>
                <tr><td>10.</td><td>Nomor Telepon Rumah/HP</td><td>:</td><td>{{ $student->phone ?? '-' }}</td></tr>
                <tr><td>11.</td><td>Sekolah Asal</td><td>:</td><td>{{ $student->origin_school ?? '-' }}</td></tr>
                <tr><td>12.</td><td>Diterima di sekolah ini</td><td>:</td><td></td></tr>
                <tr><td></td><td style="padding-left: 14px;">a. Di kelas</td><td>:</td><td>{{ $student->accepted_grade ?? ($classroom?->grade_level ?? '-') }}</td></tr>
                <tr><td></td><td style="padding-left: 14px;">b. Pada tanggal</td><td>:</td><td>{{ $student->accepted_date?->locale('id')->translatedFormat('d F Y') ?? '-' }}</td></tr>
                <tr><td>13.</td><td>Nama Orang Tua</td><td>:</td><td></td></tr>
                <tr><td></td><td style="padding-left: 14px;">a. Ayah</td><td>:</td><td>{{ $student->father_name ?? '-' }}</td></tr>
                <tr><td></td><td style="padding-left: 14px;">b. Ibu</td><td>:</td><td>{{ $student->mother_name ?? '-' }}</td></tr>
                <tr><td>14.</td><td>Alamat Orang Tua</td><td>:</td><td>{{ $student->parent_address ?? ($student->address ?? '-') }}</td></tr>
                <tr><td>15.</td><td>Pekerjaan Orang Tua</td><td>:</td><td></td></tr>
                <tr><td></td><td style="padding-left: 14px;">a. Ayah</td><td>:</td><td>{{ $student->father_job ?? '-' }}</td></tr>
                <tr><td></td><td style="padding-left: 14px;">b. Ibu</td><td>:</td><td>{{ $student->mother_job ?? '-' }}</td></tr>
                <tr><td>16.</td><td>Nama Wali Siswa</td><td>:</td><td>{{ $student->guardian_name ?? '-' }}</td></tr>
                <tr><td></td><td style="padding-left: 14px;">Pekerjaan Wali</td><td>:</td><td>{{ $student->guardian_job ?? '-' }}</td></tr>
                <tr><td></td><td style="padding-left: 14px;">Alamat Wali Siswa</td><td>:</td><td>{{ $student->guardian_address ?? '-' }}</td></tr>
            </table>

            <table class="bio-bottom">
                <tr>
                    <td style="width: 24%;"></td>
                    <td style="width: 26%; vertical-align: middle;">
                        <div class="photo-box">
                            Foto<br>3x4
                        </div>
                    </td>
                    <td style="width: 50%; vertical-align: top; padding-left: 18px; font-size: 9.5pt;">
                        {{ $reportPlace }}@if ($formattedDate !== ''), {{ $formattedDate }}@endif<br>
                        {{ $school->printSetting('print_headmaster_label') }}
                        <div style="height: 54px;"></div>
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
