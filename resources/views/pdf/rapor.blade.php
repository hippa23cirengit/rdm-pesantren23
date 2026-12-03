<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Rapor Santri — {{ $classroom?->name ?? 'MTs Persis 23 Cirengit' }}</title>
    <style>
        @page { size: A4 portrait; margin: 14mm 15mm; }
        body { font-family: "Times New Roman", Times, serif; color: #111; font-size: 11pt; line-height: 1.35; margin: 0; }
        .no-print { background: #f3f4f6; padding: 10px 16px; border-bottom: 1px solid #d1d5db; display: flex; justify-content: space-between; align-items: center; font-family: sans-serif; font-size: 13px; }
        .btn-print { background: #0f766e; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .sheet { position: relative; max-width: 210mm; margin: 0 auto; padding: 8px; }
        .watermark { position: fixed; top: 45%; left: 50%; transform: translate(-50%, -50%) rotate(-30deg); font-size: 46pt; color: rgba(0,0,0,0.06); pointer-events: none; z-index: 0; font-weight: bold; white-space: nowrap; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 12px; }
        .header h2 { margin: 0; font-size: 13pt; text-transform: uppercase; }
        .header h3 { margin: 2px 0; font-size: 12pt; }
        .header p { margin: 2px 0; font-size: 9.5pt; }
        .meta { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 10.5pt; }
        .meta td { padding: 2px 4px; vertical-align: top; }
        table.grid { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 10pt; }
        table.grid th, table.grid td { border: 1px solid #000; padding: 4px 6px; }
        table.grid th { background: #f3f4f6; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .group-row { background: #eef2f7; font-weight: bold; }
        .signatures { width: 100%; margin-top: 22px; border-collapse: collapse; text-align: center; font-size: 10.5pt; }
        .signatures td { width: 33.3%; vertical-align: top; padding: 4px 8px; }
        .sign-space { height: 54px; }
        .page-break { page-break-after: always; }
        @media print { .no-print { display: none; } .sheet { max-width: none; padding: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <span>Pratinjau Cetak Rapor A4 ({{ $packets->count() }} santri)</span>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    @if ($activePeriod?->show_watermark && $activePeriod->watermark_text)
        <div class="watermark">{{ $activePeriod->watermark_text }}</div>
    @endif

    @foreach ($packets as $packet)
        @php($student = $packet['student'])
        <div class="sheet {{ ! $loop->last ? 'page-break' : '' }}">
            <div class="header">
                <h2>LAPORAN HASIL BELAJAR SANTRI (RAPOR)</h2>
                <h3>{{ $school->name }}</h3>
                <p>{{ $school->address ?? 'Cirengit' }} • NSM: {{ $school->nsm ?? '-' }} • NPSN: {{ $school->npsn ?? '-' }}</p>
            </div>

            <table class="meta">
                <tr>
                    <td style="width: 18%;">Nama Santri</td><td style="width: 34%;">: <strong>{{ $student->name }}</strong></td>
                    <td style="width: 18%;">Kelas / Rombel</td><td style="width: 30%;">: {{ $classroom?->name }}</td>
                </tr>
                <tr>
                    <td>NIS / NISN</td><td>: {{ $student->nis }} / {{ $student->nisn ?? '-' }}</td>
                    <td>Tahun Pelajaran</td><td>: {{ $activePeriod?->academic_year }} ({{ ucfirst($activePeriod?->semester ?? '') }})</td>
                </tr>
            </table>

            <table class="grid">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 34%;">Mata Pelajaran</th>
                        <th style="width: 8%;">KKM</th>
                        <th style="width: 10%;">Nilai</th>
                        <th style="width: 24%;">Huruf</th>
                        <th style="width: 9%;">Predikat</th>
                        <th style="width: 10%;">Rata Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    @php($currentGroup = null)
                    @foreach ($packet['scores'] as $idx => $score)
                        @if ($currentGroup !== $score['group'])
                            @php($currentGroup = $score['group'])
                            <tr class="group-row">
                                <td colspan="7">{{ $currentGroup }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>{{ $score['subject'] }}</td>
                            <td class="text-center">{{ $score['kkm'] }}</td>
                            <td class="text-center"><strong>{{ $score['score'] ?? '-' }}</strong></td>
                            <td>{{ $score['words'] }}</td>
                            <td class="text-center">{{ $score['predicate'] }}</td>
                            <td class="text-center">{{ $score['class_avg'] }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" style="text-align: right; font-weight: bold;">Jumlah / Peringkat</td>
                        <td class="text-center"><strong>{{ $packet['total_score'] }}</strong></td>
                        <td colspan="3">Rata-rata: <strong>{{ $packet['avg_score'] }}</strong> • Peringkat: <strong>{{ $packet['rank_label'] }}</strong></td>
                    </tr>
                </tbody>
            </table>

            <table class="grid">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 50%;">Aspek Kepribadian</th>
                        <th style="width: 15%;">Nilai</th>
                        <th style="width: 30%;">Predikat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($packet['personalities'] as $pIdx => $pers)
                        <tr>
                            <td class="text-center">{{ $pIdx + 1 }}</td>
                            <td>{{ $pers['aspect'] }}</td>
                            <td class="text-center">{{ $pers['score'] }}</td>
                            <td class="text-center">{{ $pers['predicate'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <table class="grid">
                <thead>
                    <tr>
                        <th style="width: 35%;">Ekstrakurikuler</th>
                        <th style="width: 15%;">Nilai</th>
                        <th style="width: 20%;">Predikat</th>
                        <th style="width: 30%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($packet['extracurriculars'] as $ekskul)
                        <tr>
                            <td>{{ $ekskul['name'] }}</td>
                            <td class="text-center">{{ $ekskul['score'] }}</td>
                            <td class="text-center">{{ $ekskul['predicate'] }}</td>
                            <td>{{ $ekskul['note'] ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">-</td></tr>
                    @endforelse
                </tbody>
            </table>

            <table class="grid">
                <tr>
                    <td style="width: 33%;">Sakit: <strong>{{ $packet['attendance']['sick'] }}</strong> hari</td>
                    <td style="width: 33%;">Izin: <strong>{{ $packet['attendance']['permission'] }}</strong> hari</td>
                    <td style="width: 34%;">Tanpa Keterangan: <strong>{{ $packet['attendance']['absent'] }}</strong> hari</td>
                </tr>
                <tr>
                    <td colspan="3"><strong>Catatan Wali Kelas:</strong> {{ $packet['homeroom_note'] }}</td>
                </tr>
            </table>

            <table class="signatures">
                <tr>
                    <td>Mengetahui,<br>Orang Tua / Wali</td>
                    <td>Mengetahui,<br>Mudir / Kepala Madrasah</td>
                    <td>{{ $activePeriod?->report_place ?? 'Cirengit' }}, {{ $activePeriod?->report_date?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y') }}<br>Wali Kelas {{ $classroom?->name }}</td>
                </tr>
                <tr>
                    <td class="sign-space"></td>
                    <td class="sign-space"></td>
                    <td class="sign-space"></td>
                </tr>
                <tr>
                    <td>( .................................... )</td>
                    <td><strong>{{ $school->mudir ?? '....................................' }}</strong>@if ($school->mudir_nip)<br><span style="font-size: 9.5pt;">NIP. {{ $school->mudir_nip }}</span>@endif</td>
                    <td><strong>{{ $classroom?->homeroomTeacher?->name ?? '....................................' }}</strong></td>
                </tr>
            </table>
        </div>
    @endforeach
</body>
</html>
