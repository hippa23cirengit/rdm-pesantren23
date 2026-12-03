<?php

namespace App\Modules\ReportCards\Queries;

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Homeroom\Models\StudentAchievement;
use App\Modules\Homeroom\Models\StudentAttendance;
use App\Modules\Homeroom\Models\StudentExtracurricular;
use App\Modules\Homeroom\Models\StudentHomeroomNote;
use App\Modules\Homeroom\Models\StudentPersonality;
use App\Modules\Students\Models\StudentEnrollment;
use App\Shared\Support\TerbilangHelper;
use Illuminate\Support\Collection;

class ReportCardsQuery
{
    /**
     * Susun data leger nilai kelas dan paket rapor santri siap tampil maupun siap cetak A4.
     *
     * @return array<string, mixed>
     */
    public function get(?User $user = null, ?int $classroomId = null, ?int $previewStudentId = null): array
    {
        $school = SchoolProfile::current();
        $activePeriod = AcademicPeriod::active();

        if ($activePeriod === null) {
            return [
                'school' => $school,
                'activePeriod' => null,
                'classrooms' => collect(),
                'classroom' => null,
                'assignments' => collect(),
                'ledgerRows' => collect(),
                'packets' => collect(),
                'previewPacket' => null,
            ];
        }

        $classrooms = Classroom::query()
            ->where('academic_period_id', $activePeriod->id)
            ->with('homeroomTeacher:id,name,nuptk')
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get();

        $classroom = $classroomId !== null
            ? $classrooms->firstWhere('id', $classroomId)
            : ($user !== null ? $classrooms->firstWhere('homeroom_teacher_id', $user->id) : null)
            ?? $classrooms->first();

        if ($classroom === null) {
            return [
                'school' => $school,
                'activePeriod' => $activePeriod,
                'classrooms' => $classrooms,
                'classroom' => null,
                'assignments' => collect(),
                'ledgerRows' => collect(),
                'packets' => collect(),
                'previewPacket' => null,
            ];
        }

        $assignments = TeachingAssignment::query()
            ->where('academic_period_id', $activePeriod->id)
            ->where('classroom_id', $classroom->id)
            ->with(['subject.group', 'teacher:id,name'])
            ->get()
            ->sortBy(static fn (TeachingAssignment $assignment): string => sprintf(
                '%04d-%s',
                $assignment->subject?->group?->sort_order ?? 999,
                $assignment->subject?->code ?? '',
            ))
            ->values();

        $enrollments = StudentEnrollment::query()
            ->where('academic_period_id', $activePeriod->id)
            ->where('classroom_id', $classroom->id)
            ->where('is_active', true)
            ->whereHas('student', static fn ($q) => $q->where('status', 'active'))
            ->with('student')
            ->get()
            ->sortBy(static fn (StudentEnrollment $enrollment): string => $enrollment->student?->name ?? '')
            ->values();

        $studentIds = $enrollments->pluck('student_id')->all();
        $assignmentIds = $assignments->pluck('id')->all();

        $finalGradesByStudent = $studentIds === [] || $assignmentIds === []
            ? collect()
            : FinalGrade::query()
                ->whereIn('teaching_assignment_id', $assignmentIds)
                ->whereIn('student_id', $studentIds)
                ->get()
                ->groupBy('student_id');

        $classAvgByAssignment = [];
        $allFinalGrades = $assignmentIds === [] || $studentIds === []
            ? collect()
            : FinalGrade::query()
                ->whereIn('teaching_assignment_id', $assignmentIds)
                ->whereIn('student_id', $studentIds)
                ->whereNotNull('hpa')
                ->get()
                ->groupBy('teaching_assignment_id');

        foreach ($assignments as $assignment) {
            $scores = $allFinalGrades->get($assignment->id, collect())->pluck('hpa')->filter(static fn ($v): bool => $v !== null);
            $classAvgByAssignment[$assignment->id] = $scores->isNotEmpty()
                ? number_format((float) $scores->avg(), 1)
                : '—';
        }

        $attendances = $studentIds === []
            ? collect()
            : StudentAttendance::query()
                ->where('academic_period_id', $activePeriod->id)
                ->whereIn('student_id', $studentIds)
                ->get()
                ->keyBy('student_id');

        $personalities = $studentIds === []
            ? collect()
            : StudentPersonality::query()
                ->where('academic_period_id', $activePeriod->id)
                ->whereIn('student_id', $studentIds)
                ->get()
                ->keyBy('student_id');

        $extracurriculars = $studentIds === []
            ? collect()
            : StudentExtracurricular::query()
                ->where('academic_period_id', $activePeriod->id)
                ->whereIn('student_id', $studentIds)
                ->with('extracurricular:id,name')
                ->get()
                ->groupBy('student_id');

        $achievements = $studentIds === []
            ? collect()
            : StudentAchievement::query()
                ->where('academic_period_id', $activePeriod->id)
                ->whereIn('student_id', $studentIds)
                ->orderBy('id')
                ->get()
                ->groupBy('student_id');

        $notes = $studentIds === []
            ? collect()
            : StudentHomeroomNote::query()
                ->where('academic_period_id', $activePeriod->id)
                ->whereIn('student_id', $studentIds)
                ->get()
                ->keyBy('student_id');

        $rawRows = $enrollments->map(static function (StudentEnrollment $enrollment) use (
            $assignments,
            $finalGradesByStudent,
            $attendances,
        ): array {
            $student = $enrollment->student;
            $studentGrades = $finalGradesByStudent->get($student->id, collect())->keyBy('teaching_assignment_id');

            $scoresByAssignment = [];
            $numericScores = [];
            foreach ($assignments as $assignment) {
                $grade = $studentGrades->get($assignment->id);
                $hpa = $grade?->hpa;
                $scoresByAssignment[$assignment->id] = $hpa;
                if ($hpa !== null) {
                    $numericScores[] = (int) $hpa;
                }
            }

            $total = array_sum($numericScores);
            $avg = count($numericScores) > 0 ? round($total / count($numericScores), 1) : 0.0;
            $attendance = $attendances->get($student->id);
            $sia = ($attendance?->sick ?? 0).'/'.($attendance?->permission ?? 0).'/'.($attendance?->absent ?? 0);

            return [
                'student' => $student,
                'scores_by_assignment' => $scoresByAssignment,
                'total' => $total,
                'avg' => $avg,
                'sia' => $sia,
            ];
        });

        $rankedRows = $rawRows
            ->sortByDesc('total')
            ->values()
            ->map(static function (array $row, int $index): array {
                $row['rank'] = $index + 1;

                return $row;
            });

        $totalStudents = $rankedRows->count();
        $topLimit = (int) $activePeriod->top_rank_limit;

        $packets = $rankedRows->map(static function (array $row) use (
            $classroom,
            $assignments,
            $finalGradesByStudent,
            $classAvgByAssignment,
            $attendances,
            $personalities,
            $extracurriculars,
            $achievements,
            $notes,
            $totalStudents,
            $topLimit,
        ): array {
            $student = $row['student'];
            $studentGrades = $finalGradesByStudent->get($student->id, collect())->keyBy('teaching_assignment_id');
            $attendance = $attendances->get($student->id);
            $personality = $personalities->get($student->id);
            $note = $notes->get($student->id);

            $scoreItems = $assignments->map(static function (TeachingAssignment $assignment) use (
                $studentGrades,
                $classAvgByAssignment,
            ): array {
                $grade = $studentGrades->get($assignment->id);
                $hpa = $grade?->hpa !== null ? (int) $grade->hpa : null;

                return [
                    'group' => $assignment->subject?->group?->name ?? 'Umum',
                    'code' => $assignment->subject?->code ?? '—',
                    'subject' => $assignment->subject?->name ?? '—',
                    'kkm' => $assignment->subject?->kkm ?? 75,
                    'score' => $hpa,
                    'words' => TerbilangHelper::scoreWords($hpa),
                    'predicate' => $hpa !== null ? ($grade->predicate ?? TerbilangHelper::mapelPredicate($hpa)) : '—',
                    'class_avg' => $classAvgByAssignment[$assignment->id] ?? '—',
                    'is_passed' => (bool) ($grade?->is_passed ?? false),
                ];
            });

            $personalityAspects = [
                'Ibadah' => (int) ($personality?->ibadah ?? 80),
                'Akhlaq' => (int) ($personality?->akhlaq ?? 80),
                'Kerajinan' => (int) ($personality?->kerajinan ?? 80),
                'Kedisiplinan' => (int) ($personality?->kedisiplinan ?? 80),
                'Kerapihan' => (int) ($personality?->kerapihan ?? 80),
                'Kebersihan' => (int) ($personality?->kebersihan ?? 80),
            ];

            $personalityItems = collect($personalityAspects)->map(static function (int $score, string $aspect): array {
                return [
                    'aspect' => $aspect,
                    'score' => $score,
                    'predicate' => TerbilangHelper::attitudePredicate($score),
                ];
            })->values();

            $ekskulItems = $extracurriculars->get($student->id, collect())->map(static function (StudentExtracurricular $item): array {
                return [
                    'name' => $item->extracurricular?->name ?? '—',
                    'score' => $item->score ?? 0,
                    'predicate' => $item->predicate ?? TerbilangHelper::attitudePredicate($item->score),
                    'note' => $item->note ?? '',
                ];
            })->values();

            $achievementItems = $achievements->get($student->id, collect());

            $rank = $row['rank'];
            $rankLabel = $rank <= $topLimit
                ? $rank.' dari '.$totalStudents.' santri'
                : 'Tidak ditampilkan (di luar '.$topLimit.' besar)';

            return [
                'student' => $student,
                'classroom' => $classroom,
                'rank' => $rank,
                'rank_label' => $rankLabel,
                'total_score' => $row['total'],
                'avg_score' => $row['avg'],
                'scores' => $scoreItems,
                'personalities' => $personalityItems,
                'extracurriculars' => $ekskulItems,
                'achievements' => $achievementItems,
                'attendance' => [
                    'sick' => (int) ($attendance?->sick ?? 0),
                    'permission' => (int) ($attendance?->permission ?? 0),
                    'absent' => (int) ($attendance?->absent ?? 0),
                ],
                'homeroom_note' => $note?->note ?: 'Ananda menunjukkan perkembangan belajar dan sikap yang baik.',
            ];
        });

        $previewPacket = $previewStudentId !== null
            ? ($packets->first(static fn (array $packet): bool => $packet['student']->id === $previewStudentId) ?? $packets->first())
            : $packets->first();

        return [
            'school' => $school,
            'activePeriod' => $activePeriod,
            'classrooms' => $classrooms,
            'classroom' => $classroom,
            'assignments' => $assignments,
            'ledgerRows' => $rankedRows,
            'packets' => $packets,
            'previewPacket' => $previewPacket,
        ];
    }

    /**
     * Ambil paket rapor untuk satu santri pada periode aktif atau periode rombel.
     *
     * @return array<string, mixed>
     */
    public function forStudent(int $studentId): array
    {
        $activePeriod = AcademicPeriod::active();
        $enrollment = $activePeriod !== null
            ? StudentEnrollment::query()
                ->where('academic_period_id', $activePeriod->id)
                ->where('student_id', $studentId)
                ->where('is_active', true)
                ->first()
            : null;

        $data = $this->get(classroomId: $enrollment?->classroom_id, previewStudentId: $studentId);
        $data['packets'] = $data['previewPacket'] !== null
            ? new Collection([$data['previewPacket']])
            : collect();

        return $data;
    }
}
