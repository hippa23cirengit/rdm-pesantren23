<?php

namespace App\Modules\ReportCards\Actions;

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentEnrollment;
use Illuminate\Support\Facades\Gate;

class AuthorizeReportCardPrintAction
{
    /**
     * Pastikan pengguna berwenang mencetak rapor/leger untuk rombel atau santri terkait.
     */
    public function execute(
        User $user,
        ?Classroom $classroom = null,
        ?Student $student = null,
        ?int $periodId = null,
        string $ability = 'exportReportCards',
    ): void {
        if ($user->can('academic.settings.manage') || $user->can('access_control.users.manage')) {
            return;
        }

        $targetClassroom = $classroom ?? $this->resolveStudentClassroom($student, $periodId);
        if ($targetClassroom === null) {
            abort(403, 'Anda hanya diperbolehkan mencetak dokumen untuk rombel binaan Anda.');
        }

        Gate::authorize($ability, $targetClassroom);
    }

    private function resolveStudentClassroom(?Student $student, ?int $periodId): ?Classroom
    {
        if ($student === null) {
            return null;
        }

        $targetPeriod = $periodId !== null
            ? (AcademicPeriod::query()->find($periodId) ?? AcademicPeriod::active())
            : AcademicPeriod::active();

        if ($targetPeriod === null) {
            return null;
        }

        return StudentEnrollment::query()
            ->where('academic_period_id', $targetPeriod->id)
            ->where('student_id', $student->id)
            ->where('is_active', true)
            ->with('classroom')
            ->first()
            ?->classroom;
    }
}
