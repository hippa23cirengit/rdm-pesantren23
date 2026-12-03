<?php

namespace App\Modules\Academic\Queries;

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use App\Modules\Academic\Models\TeachingAssignment;

class AcademicQuery
{
    /**
     * Ambil seluruh data master modul Lembaga & Mengajar untuk periode aktif.
     *
     * @return array<string, mixed>
     */
    public function get(?int $selectedClassroomId = null): array
    {
        $school = SchoolProfile::current();
        $activePeriod = AcademicPeriod::active();
        $periods = AcademicPeriod::query()->orderByDesc('is_active')->orderByDesc('id')->get();

        $subjectGroups = SubjectGroup::query()
            ->withCount('subjects')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $subjects = Subject::query()
            ->with([
                'group:id,name,sort_order',
                'teachingAssignments' => static fn ($q) => $activePeriod !== null
                    ? $q->where('academic_period_id', $activePeriod->id)->with(['teacher:id,name', 'classroom:id,name'])
                    : $q->whereRaw('1 = 0'),
            ])
            ->orderBy('grade_level')
            ->orderBy('code')
            ->get();

        $classrooms = $activePeriod !== null
            ? Classroom::query()
                ->where('academic_period_id', $activePeriod->id)
                ->with('homeroomTeacher:id,name')
                ->withCount(['enrollments' => static fn ($q) => $q->where('is_active', true)])
                ->orderBy('grade_level')
                ->orderBy('name')
                ->get()
            : collect();

        $teachers = User::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'nuptk']);

        $selectedClassroom = $selectedClassroomId !== null
            ? $classrooms->firstWhere('id', $selectedClassroomId)
            : $classrooms->first();

        $assignmentRows = collect();
        if ($selectedClassroom !== null && $activePeriod !== null) {
            $existingBySubject = TeachingAssignment::query()
                ->where('classroom_id', $selectedClassroom->id)
                ->get()
                ->keyBy('subject_id');

            $assignmentRows = $subjects
                ->where('grade_level', $selectedClassroom->grade_level)
                ->values()
                ->map(static function (Subject $subject) use ($existingBySubject): array {
                    $existing = $existingBySubject->get($subject->id);

                    return [
                        'subject' => $subject,
                        'teacher_id' => $existing?->teacher_id,
                        'status' => $existing?->status ?? 'draft',
                    ];
                });
        }

        return [
            'school' => $school,
            'activePeriod' => $activePeriod,
            'periods' => $periods,
            'subjectGroups' => $subjectGroups,
            'subjects' => $subjects,
            'classrooms' => $classrooms,
            'teachers' => $teachers,
            'selectedClassroom' => $selectedClassroom,
            'assignmentRows' => $assignmentRows,
        ];
    }
}
