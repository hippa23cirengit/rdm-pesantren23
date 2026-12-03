<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Sampul Rapor — {{ $classroom?->name ?? $school->name }}</title>
    @include('pdf.partials.f4-styles')
    <style>
        .cover-sheet {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
            min-height: 295mm;
            padding: 18mm 18mm 20mm;
        }
        .cover-top-logo {
            width: 84px;
            height: 84px;
            object-fit: contain;
            margin: 0 auto 8px;
        }
        .cover-main-logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            margin: 0 auto;
        }
        .cover-identity {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            text-align: left;
            font-size: 11.5pt;
            font-weight: 700;
        }
        .cover-identity td {
            padding: 4px 6px;
            vertical-align: top;
        }
    </style>
</head>
<body>
    @php
        $kopLines = $school->resolvedKopLines();
        $leftLogoUrl = $school->resolvedLogoUrl('left');
        $rightLogoUrl = $school->resolvedLogoUrl('right');
        $centerLogoUrl = $rightLogoUrl ?? $leftLogoUrl;
        $showTopLogo = $leftLogoUrl && $rightLogoUrl;
    @endphp

    <div class="no-print">
        <span>Cetak Sampul Rapor F4 ({{ $packets->count() }} santri)</span>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    @foreach ($packets as $packet)
        @php($student = $packet['student'])
        <div class="sheet cover-sheet {{ ! $loop->last ? 'page-break' : '' }}">
            <div>
                @if ($showTopLogo)
                    <img src="{{ $leftLogoUrl }}" alt="Logo Instansi" class="cover-top-logo" />
                @endif
                @if ($kopLines['line1'])
                    <p style="margin: 0; font-size: 10.5pt; font-weight: 700; text-transform: uppercase;">
                        {{ $kopLines['line1'] }}
                    </p>
                @endif

                <div style="margin-top: 28px;">
                    <h2 style="margin: 0; font-size: 14.5pt; font-weight: 700; text-transform: uppercase;">{{ $school->printSetting('print_cover_title') }}</h2>
                    <h3 style="margin: 6px 0 0; font-size: 14pt; font-weight: 700; text-transform: uppercase;">{{ $school->printSetting('print_cover_subtitle') }}</h3>
                </div>
            </div>

            <div>
                @if ($centerLogoUrl)
                    <img src="{{ $centerLogoUrl }}" alt="Logo Madrasah" class="cover-main-logo" />
                @endif
            </div>

            <div>
                <table class="cover-identity">
                    <tr>
                        <td style="width: 34%;">NAMA</td>
                        <td style="width: 4%;">:</td>
                        <td>{{ strtoupper($student->name) }}</td>
                    </tr>
                    <tr>
                        <td>NIS MADRASAH</td>
                        <td>:</td>
                        <td>{{ $student->nis }}</td>
                    </tr>
                    <tr>
                        <td>NIS NASIONAL</td>
                        <td>:</td>
                        <td>{{ $student->nisn ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            <div>
                <p style="margin: 0; font-weight: 700; font-size: 13pt; text-transform: uppercase;">{{ strtoupper($kopLines['line2']) }}</p>
                @if ($school->print_cover_regency)
                    <p style="margin: 4px 0 0; font-weight: 700; font-size: 11.5pt; text-transform: uppercase;">{{ $school->print_cover_regency }}</p>
                @endif
                @if ($school->print_cover_province)
                    <p style="margin: 4px 0 0; font-weight: 700; font-size: 11.5pt; text-transform: uppercase;">{{ $school->print_cover_province }}</p>
                @endif
            </div>
        </div>
    @endforeach
</body>
</html>
