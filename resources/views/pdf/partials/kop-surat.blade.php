@php
    $kopLines = $school->resolvedKopLines();
    $leftLogoUrl = $school->resolvedLogoUrl('left');
    $rightLogoUrl = $school->resolvedLogoUrl('right');
@endphp
<table class="kop-table">
    <tr>
        <td style="width: 14%; text-align: left;">
            @if ($leftLogoUrl)
                <img src="{{ $leftLogoUrl }}" alt="Logo Kiri" class="kop-logo" />
            @endif
        </td>
        <td class="kop-center" style="width: 72%;">
            @if ($kopLines['line1'])
                <h2>{{ $kopLines['line1'] }}</h2>
            @endif
            <h3>{{ strtoupper($kopLines['line2']) }}</h3>
            @if ($kopLines['line3'])
                <p>{{ $kopLines['line3'] }}</p>
            @endif
            @if ($kopLines['line4'])
                <p style="font-style: normal; font-size: 8.5pt;">{{ $kopLines['line4'] }}</p>
            @endif
        </td>
        <td style="width: 14%; text-align: right;">
            @if ($rightLogoUrl)
                <img src="{{ $rightLogoUrl }}" alt="Logo Kanan" class="kop-logo" />
            @endif
        </td>
    </tr>
</table>
