<?php

namespace App\Modules\ReportCards\Http\Controllers;

use App\Modules\Academic\Models\Classroom;
use App\Modules\ReportCards\Queries\ReportCardsQuery;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportClassroomLedgerExcelController
{
    public function __invoke(Request $request, Classroom $classroom, ReportCardsQuery $query): StreamedResponse
    {
        Gate::authorize('viewLedger', $classroom);

        $data = $query->get($request->user(), $classroom->id);
        $filename = 'Leger-'.preg_replace('/[^A-Za-z0-9_-]+/', '-', $classroom->name).'.xlsx';

        $headers = ['No', 'NIS', 'NISN', 'Nama Santri', 'L/P'];
        foreach ($data['assignments'] as $assignment) {
            $headers[] = $assignment->subject?->code ?? 'MAPEL';
        }
        $headers[] = 'Total';
        $headers[] = 'Rata-rata';
        $headers[] = 'Peringkat';
        $headers[] = 'S/I/A';

        $sortedLedgerRows = $data['ledgerRows']
            ->sortBy(static fn (array $row): string => mb_strtolower($row['student']->name))
            ->values();

        $rows = [];
        foreach ($sortedLedgerRows as $index => $row) {
            $student = $row['student'];
            $line = [
                $index + 1,
                $student->nis ?? '',
                $student->nisn ?? '',
                strtoupper($student->name),
                $student->gender,
            ];
            foreach ($data['assignments'] as $assignment) {
                $line[] = $row['scores_by_assignment'][$assignment->id] ?? '';
            }
            $line[] = $row['total'];
            $line[] = $row['avg'];
            $line[] = $row['rank'];
            $line[] = $row['sia'];

            $rows[] = $line;
        }

        if ($sortedLedgerRows->isNotEmpty()) {
            $avgRow = ['', '', '', 'RATA-RATA KELAS', ''];
            foreach ($data['assignments'] as $assignment) {
                $scores = $sortedLedgerRows
                    ->map(static fn (array $row) => $row['scores_by_assignment'][$assignment->id] ?? null)
                    ->filter(static fn ($value): bool => $value !== null);

                $avgRow[] = $scores->isNotEmpty() ? round($scores->avg(), 1) : '';
            }
            $avgRow[] = round($sortedLedgerRows->avg('total'), 1);
            $avgRow[] = round($sortedLedgerRows->avg('avg'), 1);
            $avgRow[] = '';
            $avgRow[] = '';
            $rows[] = $avgRow;
        }

        $periodLabel = $data['activePeriod']?->label() ?? '';

        return XlsxWorkbook::download(
            filename: $filename,
            title: "LEGER NILAI KELAS {$classroom->name} — {$data['school']->name}",
            subtitle: "Periode {$periodLabel} • Wali Kelas: ".($classroom->homeroomTeacher?->name ?? '—'),
            headers: $headers,
            rows: $rows,
            emptyBorderedRows: 0,
            textColumns: [1, 2],
        );
    }
}
