<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\SchoolProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SwitchAcademicPeriodAction
{
    public function __construct(
        private readonly CarryForwardPeriodStructureAction $carryForward,
        private readonly SyncPeriodAcademicRolesAction $syncRoles,
    ) {}

    /**
     * Aktifkan periode tertentu sambil mencegah mundur tahun pelajaran.
     */
    public function execute(AcademicPeriod $targetPeriod, bool $allowUninitializedYear = false): AcademicPeriod
    {
        return DB::transaction(function () use ($targetPeriod, $allowUninitializedYear): AcademicPeriod {
            $currentActive = AcademicPeriod::query()->where('is_active', true)->first();

            if ($currentActive !== null && $targetPeriod->startYear() < $currentActive->startYear()) {
                throw ValidationException::withMessages([
                    'academic_year' => "Tahun pelajaran tidak dapat dimundurkan dari {$currentActive->academic_year} ke {$targetPeriod->academic_year}. Gunakan menu Arsip Rapor untuk melihat dan mencetak rapor tahun lalu.",
                ]);
            }

            $siblingSource = $this->findSiblingSourcePeriod($targetPeriod);

            if (
                ! $allowUninitializedYear
                && $currentActive !== null
                && $targetPeriod->academic_year !== $currentActive->academic_year
                && ! $targetPeriod->classrooms()->exists()
                && $siblingSource === null
            ) {
                throw ValidationException::withMessages([
                    'academic_year' => "Tahun pelajaran {$targetPeriod->academic_year} belum dibuka. Gunakan alur Buka Tahun Ajaran Baru pada Semester Genap.",
                ]);
            }

            AcademicPeriod::query()->whereKeyNot($targetPeriod->id)->update(['is_active' => false]);
            AcademicPeriod::query()->whereKey($targetPeriod->id)->update(['is_active' => true]);

            if ($siblingSource !== null) {
                $this->carryForward->execute($siblingSource, $targetPeriod);
            }

            $freshTarget = $targetPeriod->fresh() ?? $targetPeriod;
            $this->syncRoles->execute($freshTarget);

            return $freshTarget;
        });
    }

    /**
     * Pindahkan semester aktif (Ganjil/Genap) dalam tahun pelajaran yang sedang berjalan.
     */
    public function switchSemester(AcademicPeriod $currentPeriod, string $targetSemester): AcademicPeriod
    {
        return DB::transaction(function () use ($currentPeriod, $targetSemester): AcademicPeriod {
            $targetPeriod = AcademicPeriod::query()->firstOrCreate(
                [
                    'academic_year' => $currentPeriod->academic_year,
                    'semester' => $targetSemester,
                ],
                [
                    'is_active' => false,
                    'report_place' => SchoolProfile::current()->resolvePrintReportPlace($currentPeriod),
                    'top_rank_limit' => $currentPeriod->top_rank_limit,
                    'default_weight_nh' => $currentPeriod->default_weight_nh,
                    'default_weight_pts' => $currentPeriod->default_weight_pts,
                    'default_weight_pas' => $currentPeriod->default_weight_pas,
                    'min_attendance_percent' => $currentPeriod->min_attendance_percent,
                    'max_unfinished_subjects' => $currentPeriod->max_unfinished_subjects,
                    'min_attitude_score' => $currentPeriod->min_attitude_score,
                ],
            );

            return $this->execute($targetPeriod);
        });
    }

    private function findSiblingSourcePeriod(AcademicPeriod $targetPeriod): ?AcademicPeriod
    {
        return AcademicPeriod::query()
            ->where('academic_year', $targetPeriod->academic_year)
            ->where('id', '!=', $targetPeriod->id)
            ->whereIn('id', Classroom::query()->select('academic_period_id'))
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->first();
    }
}
