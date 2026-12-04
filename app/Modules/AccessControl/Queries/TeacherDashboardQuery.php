<?php

namespace App\Modules\AccessControl\Queries;

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\Curriculum;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Grading\Models\SumatifAssessment;
use App\Modules\Homeroom\Models\Extracurricular;
use App\Modules\Students\Models\StudentEnrollment;
use Illuminate\Support\Facades\Schema;

class TeacherDashboardQuery
{
    /**
     * Ambil ringkasan tugas mengajar, progres penilaian, kelas binaan, dan ekskul untuk Dashboard Guru.
     *
     * @return array<string, mixed>
     */
    public function get(User $user): array
    {
        if (! Schema::hasTable('academic_periods')) {
            return $this->emptyState();
        }

        $activePeriod = AcademicPeriod::active();
        if ($activePeriod === null) {
            return $this->emptyState();
        }

        $assignments = TeachingAssignment::query()
            ->where('academic_period_id', $activePeriod->id)
            ->where('teacher_id', $user->id)
            ->with(['subject:id,curriculum_id,code,name', 'subject.curriculum:id,code,name', 'classroom:id,name'])
            ->get()
            ->filter(static fn (TeachingAssignment $assignment): bool => $assignment->subject !== null && $assignment->classroom !== null);

        $classroomIds = $assignments->pluck('classroom_id')->unique()->values();
        $assignmentIds = $assignments->pluck('id')->values();

        $enrollmentCounts = $classroomIds->isNotEmpty()
            ? StudentEnrollment::query()
                ->where('academic_period_id', $activePeriod->id)
                ->whereIn('classroom_id', $classroomIds)
                ->where('is_active', true)
                ->whereHas('student', static fn ($q) => $q->where('status', 'active'))
                ->selectRaw('classroom_id, COUNT(*) as total')
                ->groupBy('classroom_id')
                ->pluck('total', 'classroom_id')
            : collect();

        $gradedCounts = $assignmentIds->isNotEmpty()
            ? FinalGrade::query()
                ->whereIn('teaching_assignment_id', $assignmentIds)
                ->whereNotNull('hpa')
                ->selectRaw('teaching_assignment_id, COUNT(*) as total')
                ->groupBy('teaching_assignment_id')
                ->pluck('total', 'teaching_assignment_id')
            : collect();

        $assessmentCounts = $assignmentIds->isNotEmpty()
            ? SumatifAssessment::query()
                ->whereIn('teaching_assignment_id', $assignmentIds)
                ->selectRaw('teaching_assignment_id, COUNT(*) as total')
                ->groupBy('teaching_assignment_id')
                ->pluck('total', 'teaching_assignment_id')
            : collect();

        $showCurriculumBadge = Schema::hasTable('curriculums') && Curriculum::query()->count() > 1;

        $subjects = $assignments
            ->groupBy(static fn (TeachingAssignment $assignment): int => (int) $assignment->subject_id)
            ->map(static function ($group) use ($enrollmentCounts, $gradedCounts, $assessmentCounts): array {
                /** @var TeachingAssignment $first */
                $first = $group->first();

                return [
                    'code' => $first->subject->code,
                    'name' => $first->subject->name,
                    'curriculum' => $first->subject->curriculum?->name,
                    'classes' => $group
                        ->sortBy(static fn (TeachingAssignment $item): string => $item->classroom->name)
                        ->map(static fn (TeachingAssignment $item): array => [
                            'name' => $item->classroom->name,
                            'submitted' => $item->status === 'submitted',
                            'student_count' => (int) ($enrollmentCounts[$item->classroom_id] ?? 0),
                            'graded_count' => (int) ($gradedCounts[$item->id] ?? 0),
                            'assessment_count' => (int) ($assessmentCounts[$item->id] ?? 0),
                        ])
                        ->values()
                        ->all(),
                ];
            })
            ->sortBy('name')
            ->values()
            ->all();

        $classCount = $assignments->count();
        $submittedCount = $assignments->where('status', 'submitted')->count();

        $homeroomClassroom = Classroom::query()
            ->where('academic_period_id', $activePeriod->id)
            ->where('homeroom_teacher_id', $user->id)
            ->first(['id', 'name']);

        $homeroom = null;
        if ($homeroomClassroom !== null) {
            $homeroomStudents = StudentEnrollment::query()
                ->where('academic_period_id', $activePeriod->id)
                ->where('classroom_id', $homeroomClassroom->id)
                ->where('is_active', true)
                ->whereHas('student', static fn ($q) => $q->where('status', 'active'))
                ->count();

            $homeroomSubjectTotal = TeachingAssignment::query()
                ->where('academic_period_id', $activePeriod->id)
                ->where('classroom_id', $homeroomClassroom->id)
                ->whereNotNull('teacher_id')
                ->count();

            $homeroomSubjectSubmitted = TeachingAssignment::query()
                ->where('academic_period_id', $activePeriod->id)
                ->where('classroom_id', $homeroomClassroom->id)
                ->whereNotNull('teacher_id')
                ->where('status', 'submitted')
                ->count();

            $homeroom = [
                'name' => $homeroomClassroom->name,
                'student_count' => $homeroomStudents,
                'subject_total' => $homeroomSubjectTotal,
                'subject_submitted' => $homeroomSubjectSubmitted,
            ];
        }

        $extracurriculars = Schema::hasTable('extracurriculars')
            ? Extracurricular::query()
                ->where('coordinator_id', $user->id)
                ->withCount(['records' => static fn ($q) => $q->where('academic_period_id', $activePeriod->id)])
                ->orderBy('name')
                ->get(['id', 'name'])
                ->map(static fn (Extracurricular $ekskul): array => [
                    'id' => $ekskul->id,
                    'name' => $ekskul->name,
                    'members_count' => (int) ($ekskul->records_count ?? 0),
                ])
                ->all()
            : [];

        return [
            'activePeriodLabel' => $activePeriod->label(),
            'showCurriculumBadge' => $showCurriculumBadge,
            'subjects' => $subjects,
            'extracurriculars' => $extracurriculars,
            'homeroom_classroom' => $homeroomClassroom?->name,
            'homeroom' => $homeroom,
            'summary' => [
                'subject_count' => count($subjects),
                'class_count' => $classCount,
                'submitted_count' => $submittedCount,
                'pending_count' => max(0, $classCount - $submittedCount),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyState(): array
    {
        return [
            'activePeriodLabel' => 'Belum diatur',
            'showCurriculumBadge' => false,
            'subjects' => [],
            'extracurriculars' => [],
            'homeroom_classroom' => null,
            'homeroom' => null,
            'summary' => [
                'subject_count' => 0,
                'class_count' => 0,
                'submitted_count' => 0,
                'pending_count' => 0,
            ],
        ];
    }
}
