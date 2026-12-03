<?php

namespace App\Modules\ReportCards\Http\Controllers;

use App\Modules\Academic\Models\Classroom;
use App\Modules\ReportCards\Queries\ReportCardsQuery;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportClassroomLedgerExcelController
{
    public function __invoke(Request $request, Classroom $classroom, ReportCardsQuery $query): StreamedResponse
    {
        $data = $query->get($request->user(), $classroom->id);
        $filename = 'Leger-'.preg_replace('/[^A-Za-z0-9_-]+/', '-', $classroom->name).'.xlsx';

        $headers = ['Peringkat', 'NIS', 'NISN', 'Nama Santri', 'L/P'];
        foreach ($data['assignments'] as $assignment) {
            $headers[] = $assignment->subject?->code ?? 'MAPEL';
        }
        $headers[] = 'Jumlah';
        $headers[] = 'Rata-rata';
        $headers[] = 'S/I/A';

        $rows = [];
        foreach ($data['ledgerRows'] as $row) {
            $student = $row['student'];
            $line = [
                $row['rank'],
                $student->nis,
                $student->nisn ?? '',
                $student->name,
                $student->gender,
            ];
            foreach ($data['assignments'] as $assignment) {
                $line[] = $row['scores_by_assignment'][$assignment->id] ?? '';
            }
            $line[] = $row['total'];
            $line[] = $row['avg'];
            $line[] = $row['sia'];

            $rows[] = $line;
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
