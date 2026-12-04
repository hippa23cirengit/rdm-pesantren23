<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\TermExamScore;
use App\Modules\Students\Models\StudentEnrollment;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportSasExcelController
{
    public function __invoke(TeachingAssignment $assignment): StreamedResponse
    {
        Gate::authorize('view', $assignment);

        $assignment->loadMissing(['subject:id,code,name', 'classroom:id,name']);

        $enrollments = StudentEnrollment::query()
            ->where('academic_period_id', $assignment->academic_period_id)
            ->where('classroom_id', $assignment->classroom_id)
            ->where('is_active', true)
            ->whereHas('student', static fn ($q) => $q->where('status', 'active'))
            ->with('student:id,nis,nisn,name,gender')
            ->get()
            ->sortBy(static fn (StudentEnrollment $enrollment): string => $enrollment->student?->name ?? '')
            ->values();

        $examScores = $enrollments->isEmpty()
            ? collect()
            : TermExamScore::query()
                ->where('teaching_assignment_id', $assignment->id)
                ->whereIn('student_id', $enrollments->pluck('student_id')->all())
                ->get()
                ->keyBy('student_id');

        $rows = $enrollments->map(static function (StudentEnrollment $enrollment) use ($examScores): array {
            $student = $enrollment->student;
            $exam = $examScores->get($student->id);

            return [
                $student->nis ?? '',
                $student->nisn ?? '',
                $student->name,
                $student->gender,
                $exam?->pts_score ?? '',
                $exam?->pas_score ?? '',
            ];
        })->all();

        $code = $assignment->subject?->code ?? 'MAPEL';
        $room = $assignment->classroom?->name ?? 'KELAS';
        $safeFilename = 'Template-Nilai-Ujian-'.preg_replace('/[^A-Za-z0-9_-]+/', '-', $code.'-'.$room).'.xlsx';

        return XlsxWorkbook::download(
            filename: $safeFilename,
            title: "TEMPLATE NILAI PTS & PAS/SAS ({$assignment->subject?->name} — {$room})",
            subtitle: 'Isi nilai angka 0-100 pada kolom Nilai PTS / Nilai PAS / SAS. Jangan mengubah NISN santri.',
            headers: ['NIS', 'NISN *', 'Nama Santri', 'L/P', 'Nilai PTS', 'Nilai PAS / SAS'],
            rows: $rows,
            emptyBorderedRows: 0,
            textColumns: [0, 1],
        );
    }
}
