<?php

namespace App\Modules\Grading\Http\Controllers;

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\SumatifScore;
use App\Modules\Students\Models\StudentEnrollment;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportSumatifExcelController
{
    public function __invoke(TeachingAssignment $assignment): StreamedResponse
    {
        Gate::authorize('view', $assignment);

        $assignment->loadMissing(['subject:id,code,name', 'classroom:id,name']);
        $assessments = $assignment->sumatifAssessments()->get();
        $assessmentTitles = $assessments->isNotEmpty()
            ? $assessments->pluck('title')->all()
            : ['Sumatif 1', 'Sumatif 2', 'Sumatif 3'];

        $enrollments = StudentEnrollment::query()
            ->where('academic_period_id', $assignment->academic_period_id)
            ->where('classroom_id', $assignment->classroom_id)
            ->where('is_active', true)
            ->whereHas('student', static fn ($q) => $q->where('status', 'active'))
            ->with('student:id,nis,nisn,name,gender')
            ->get()
            ->sortBy(static fn (StudentEnrollment $enrollment): string => $enrollment->student?->name ?? '')
            ->values();

        $scoresByStudent = $assessments->isEmpty() || $enrollments->isEmpty()
            ? collect()
            : SumatifScore::query()
                ->whereIn('sumatif_assessment_id', $assessments->pluck('id')->all())
                ->whereIn('student_id', $enrollments->pluck('student_id')->all())
                ->get()
                ->groupBy('student_id');

        $rows = $enrollments->map(static function (StudentEnrollment $enrollment) use ($assessments, $assessmentTitles, $scoresByStudent): array {
            $student = $enrollment->student;
            $studentScores = $scoresByStudent->get($student->id, collect())->keyBy('sumatif_assessment_id');

            $row = [
                $student->nis ?? '',
                $student->nisn ?? '',
                $student->name,
                $student->gender,
            ];

            if ($assessments->isEmpty()) {
                foreach ($assessmentTitles as $_title) {
                    $row[] = '';
                }
            } else {
                foreach ($assessments as $assessment) {
                    $row[] = $studentScores->get($assessment->id)?->score ?? '';
                }
            }

            return $row;
        })->all();

        $code = $assignment->subject?->code ?? 'MAPEL';
        $room = $assignment->classroom?->name ?? 'KELAS';
        $safeFilename = 'Template-Nilai-Sumatif-'.preg_replace('/[^A-Za-z0-9_-]+/', '-', $code.'-'.$room).'.xlsx';

        return XlsxWorkbook::download(
            filename: $safeFilename,
            title: "TEMPLATE NILAI SUMATIF ({$assignment->subject?->name} — {$room})",
            subtitle: 'Isi nilai angka bulat 0-100 pada kolom Sumatif. Jangan mengubah NISN santri.',
            headers: array_merge(['NIS', 'NISN *', 'Nama Santri', 'L/P'], $assessmentTitles),
            rows: $rows,
            emptyBorderedRows: 0,
            textColumns: [0, 1],
        );
    }
}
