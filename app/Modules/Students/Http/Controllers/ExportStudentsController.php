<?php

namespace App\Modules\Students\Http\Controllers;

use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\Students\Models\StudentEnrollment;
use App\Modules\Students\Queries\StudentsQuery;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportStudentsController
{
    public function __invoke(Request $request, StudentsQuery $query): StreamedResponse
    {
        Gate::authorize('students.records.manage');

        $classroomId = StudentsQuery::resolveClassroomId($request->query('rombel'));
        $search = trim((string) $request->query('q', ''));
        $data = $query->get($classroomId, $search);

        $enrollments = $data['enrollments'];
        $selectedClassroom = $classroomId !== null
            ? $data['classrooms']->firstWhere('id', $classroomId)
            : null;

        $rows = $enrollments->map(static function (StudentEnrollment $enrollment): array {
            $student = $enrollment->student;

            return [
                $student->nis ?? '',
                $student->nisn ?? '',
                $student->name,
                $student->gender,
                $enrollment->classroom?->name ?? '',
                $student->birth_place ?? '',
                $student->birth_date?->format('Y-m-d') ?? '',
                $student->religion ?? '',
                $student->family_status ?? '',
                $student->birth_order !== null ? (string) $student->birth_order : '',
                $student->phone ?? '',
                $student->address ?? '',
                $student->origin_school ?? '',
                $student->accepted_date?->format('Y-m-d') ?? '',
                $student->accepted_grade ?? '',
                $student->father_name ?? '',
                $student->father_job ?? '',
                $student->mother_name ?? '',
                $student->mother_job ?? '',
                $student->parent_address ?? '',
                $student->guardian_name ?? '',
                $student->guardian_job ?? '',
                $student->guardian_address ?? '',
            ];
        })->all();

        $school = SchoolProfile::current();
        $studentLabel = $school->resolvedStudentLabel();
        $studentLabelUpper = Str::upper($studentLabel);
        $schoolTitle = Str::upper($school->name);

        $filenameSuffix = $selectedClassroom !== null
            ? '-'.preg_replace('/[^A-Za-z0-9_-]+/', '-', $selectedClassroom->name)
            : '';
        $filename = 'Export-Data-'.Str::studly($studentLabel).$filenameSuffix.'.xlsx';

        return XlsxWorkbook::download(
            filename: $filename,
            title: "EXPORT DATA {$studentLabelUpper} — {$schoolTitle}",
            subtitle: 'Struktur 23 kolom sama dengan Template Import Excel. Dapat diedit lalu diimpor ulang melalui menu Import Excel.',
            headers: DownloadStudentTemplateController::HEADERS,
            rows: $rows,
            emptyBorderedRows: 0,
            textColumns: DownloadStudentTemplateController::TEXT_COLUMNS,
        );
    }
}
