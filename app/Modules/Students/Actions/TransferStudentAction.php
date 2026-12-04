<?php

namespace App\Modules\Students\Actions;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Grading\Models\SumatifAssessment;
use App\Modules\Grading\Models\SumatifScore;
use App\Modules\Grading\Models\TermExamScore;
use App\Modules\Homeroom\Models\StudentAchievement;
use App\Modules\Homeroom\Models\StudentAttendance;
use App\Modules\Homeroom\Models\StudentHomeroomNote;
use App\Modules\Homeroom\Models\StudentPersonality;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentEnrollment;
use App\Modules\Students\Models\StudentTransfer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransferStudentAction
{
    /**
     * Pindahkan santri antar rombel setingkat dalam periode aktif, sinkronkan data terkait, dan catat riwayatnya.
     */
    public function execute(
        AcademicPeriod $period,
        Student $student,
        Classroom $toClassroom,
        string $transferDate,
        ?string $reason = null,
    ): StudentTransfer {
        $enrollment = StudentEnrollment::query()
            ->where('academic_period_id', $period->id)
            ->where('student_id', $student->id)
            ->where('is_active', true)
            ->with('classroom:id,grade_level,name')
            ->first();

        if ($enrollment === null) {
            throw ValidationException::withMessages([
                'student_id' => 'Santri belum memiliki penempatan rombel aktif pada periode berjalan.',
            ]);
        }

        if ($toClassroom->academic_period_id !== $period->id) {
            throw ValidationException::withMessages([
                'to_classroom_id' => 'Rombel tujuan harus berada pada periode akademik aktif.',
            ]);
        }

        if ($enrollment->classroom !== null && $toClassroom->grade_level !== $enrollment->classroom->grade_level) {
            throw ValidationException::withMessages([
                'to_classroom_id' => "Pindah kelas hanya diperbolehkan antar rombel setingkat (Kelas {$enrollment->classroom->grade_level}). Kenaikan kelas diproses melalui Buka Tahun Ajaran Baru.",
            ]);
        }

        if ($enrollment->classroom_id === $toClassroom->id) {
            throw ValidationException::withMessages([
                'to_classroom_id' => 'Rombel tujuan harus berbeda dari rombel santri saat ini.',
            ]);
        }

        return DB::transaction(function () use ($period, $student, $enrollment, $toClassroom, $transferDate, $reason): StudentTransfer {
            $fromClassroomId = $enrollment->classroom_id;

            $enrollment->update([
                'classroom_id' => $toClassroom->id,
            ]);

            $this->syncHomeroomRecords($period, $student, $toClassroom);
            $this->syncSubjectScores($period, $student, $fromClassroomId, $toClassroom);

            return StudentTransfer::query()->create([
                'academic_period_id' => $period->id,
                'student_id' => $student->id,
                'from_classroom_id' => $fromClassroomId,
                'to_classroom_id' => $toClassroom->id,
                'transfer_date' => $transferDate,
                'reason' => $reason,
            ]);
        });
    }

    private function syncHomeroomRecords(AcademicPeriod $period, Student $student, Classroom $toClassroom): void
    {
        $scope = ['academic_period_id' => $period->id, 'student_id' => $student->id];

        foreach ([StudentAttendance::class, StudentPersonality::class, StudentHomeroomNote::class, StudentAchievement::class] as $modelClass) {
            $modelClass::query()->where($scope)->update(['classroom_id' => $toClassroom->id]);
        }
    }

    private function syncSubjectScores(AcademicPeriod $period, Student $student, int $fromClassroomId, Classroom $toClassroom): void
    {
        $fromAssignments = TeachingAssignment::query()
            ->where('academic_period_id', $period->id)
            ->where('classroom_id', $fromClassroomId)
            ->get();

        $toAssignmentsBySubject = TeachingAssignment::query()
            ->where('academic_period_id', $period->id)
            ->where('classroom_id', $toClassroom->id)
            ->get()
            ->keyBy('subject_id');

        foreach ($fromAssignments as $fromAssignment) {
            $toAssignment = $toAssignmentsBySubject->get($fromAssignment->subject_id);
            if ($toAssignment === null) {
                continue;
            }

            foreach ([FinalGrade::class, TermExamScore::class] as $modelClass) {
                $source = $modelClass::query()
                    ->where('teaching_assignment_id', $fromAssignment->id)
                    ->where('student_id', $student->id)
                    ->first();

                if ($source !== null && ! $modelClass::query()->where('teaching_assignment_id', $toAssignment->id)->where('student_id', $student->id)->exists()) {
                    $source->update(['teaching_assignment_id' => $toAssignment->id]);
                }
            }

            $this->moveMatchingSumatifScores($fromAssignment->id, $toAssignment->id, $student->id);
        }
    }

    private function moveMatchingSumatifScores(int $fromAssignmentId, int $toAssignmentId, int $studentId): void
    {
        $toAssessments = SumatifAssessment::query()
            ->where('teaching_assignment_id', $toAssignmentId)
            ->get()
            ->keyBy(static fn (SumatifAssessment $assessment): string => Str::lower(trim($assessment->title)));

        $fromAssessments = SumatifAssessment::query()
            ->where('teaching_assignment_id', $fromAssignmentId)
            ->get();

        foreach ($fromAssessments as $fromAssessment) {
            $toAssessment = $toAssessments->get(Str::lower(trim($fromAssessment->title)));
            if ($toAssessment === null) {
                continue;
            }

            $sourceScore = SumatifScore::query()
                ->where('sumatif_assessment_id', $fromAssessment->id)
                ->where('student_id', $studentId)
                ->first();

            if ($sourceScore !== null && ! SumatifScore::query()->where('sumatif_assessment_id', $toAssessment->id)->where('student_id', $studentId)->exists()) {
                $sourceScore->update(['sumatif_assessment_id' => $toAssessment->id]);
            }
        }
    }
}
