<?php

namespace App\Modules\Students\Actions;

use App\Models\User;
use App\Modules\AccessControl\Actions\RecordActivityAction;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Grading\Models\SumatifScore;
use App\Modules\Grading\Models\TermExamScore;
use App\Modules\Homeroom\Models\StudentAchievement;
use App\Modules\Homeroom\Models\StudentAttendance;
use App\Modules\Homeroom\Models\StudentExtracurricular;
use App\Modules\Homeroom\Models\StudentHomeroomNote;
use App\Modules\Homeroom\Models\StudentPersonality;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentMutation;
use App\Modules\Students\Models\StudentTransfer;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeleteStudentAction
{
    public function __construct(
        private readonly RecordActivityAction $activity,
    ) {}

    /**
     * Hapus data santri salah input hanya jika belum memiliki riwayat akademik apa pun.
     */
    public function execute(Student $student, ?User $actor = null): void
    {
        $hasAcademicHistory = FinalGrade::query()->where('student_id', $student->id)->exists()
            || SumatifScore::query()->where('student_id', $student->id)->exists()
            || TermExamScore::query()->where('student_id', $student->id)->exists()
            || StudentAttendance::query()->where('student_id', $student->id)->exists()
            || StudentPersonality::query()->where('student_id', $student->id)->exists()
            || StudentAchievement::query()->where('student_id', $student->id)->exists()
            || StudentExtracurricular::query()->where('student_id', $student->id)->exists()
            || StudentHomeroomNote::query()->where('student_id', $student->id)->exists()
            || StudentMutation::query()->where('student_id', $student->id)->exists()
            || StudentTransfer::query()->where('student_id', $student->id)->exists()
            || $student->enrollments()->distinct('academic_period_id')->count('academic_period_id') > 1;

        if ($hasAcademicHistory) {
            throw ValidationException::withMessages([
                'student' => "Santri \"{$student->name}\" tidak dapat dihapus karena sudah memiliki riwayat nilai, absensi, prestasi, ekstrakurikuler, catatan, atau mutasi. Gunakan fitur Mutasi Keluar.",
            ]);
        }

        $name = $student->name;
        $identityLabel = $student->nisn ? "NISN {$student->nisn}" : "NIS {$student->nis}";

        DB::transaction(static function () use ($student): void {
            $student->delete();
        });

        $this->activity->execute(
            $actor,
            $actor?->name ?? 'Administrator',
            'Admin',
            "Menghapus data santri tanpa riwayat akademik: {$name} ({$identityLabel})",
        );
    }
}
