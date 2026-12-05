<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\SchoolProfile;
use Illuminate\Validation\ValidationException;

class StoreMasterAcademicYearAction
{
    /**
     * Daftarkan tahun pelajaran baru ke master periode akademik secara berurutan tanpa langsung mengaktifkannya.
     *
     * @param  array{academic_year: string, semester: string}  $data
     */
    public function execute(array $data): AcademicPeriod
    {
        $academicYear = trim($data['academic_year']);
        $semester = $data['semester'];

        if (preg_match('/^(\d{4})\/(\d{4})$/', $academicYear, $matches) !== 1 || ((int) $matches[2] !== (int) $matches[1] + 1)) {
            throw ValidationException::withMessages([
                'academic_year' => 'Tahun pelajaran harus berurutan 1 tahun, contoh: 2026/2027.',
            ]);
        }

        $startYear = (int) $matches[1];
        $activePeriod = AcademicPeriod::active();

        if ($activePeriod !== null && $startYear <= $activePeriod->startYear()) {
            throw ValidationException::withMessages([
                'academic_year' => "Tidak dapat menambah tahun pelajaran yang lebih kecil atau sama dengan tahun aktif ({$activePeriod->academic_year}).",
            ]);
        }

        $latestStartYear = AcademicPeriod::query()->get()->max(static fn (AcademicPeriod $p): int => $p->startYear());
        if ($latestStartYear !== null && $startYear !== $latestStartYear + 1) {
            $expected = ($latestStartYear + 1).'/'.($latestStartYear + 2);
            throw ValidationException::withMessages([
                'academic_year' => "Penambahan tahun pelajaran harus berurutan (+1 tahun), yakni {$expected}.",
            ]);
        }

        if (AcademicPeriod::query()->where('academic_year', $academicYear)->where('semester', $semester)->exists()) {
            throw ValidationException::withMessages([
                'academic_year' => "Tahun pelajaran {$academicYear} ({$semester}) sudah terdaftar di Master Tahun Pelajaran.",
            ]);
        }

        return AcademicPeriod::query()->create([
            'academic_year' => $academicYear,
            'semester' => $semester,
            'is_active' => false,
            'report_place' => SchoolProfile::current()->resolvePrintReportPlace($activePeriod),
            'top_rank_limit' => $activePeriod?->top_rank_limit ?? 5,
            'default_weight_nh' => $activePeriod?->default_weight_nh ?? 70,
            'default_weight_pts' => $activePeriod?->default_weight_pts ?? 0,
            'default_weight_pas' => $activePeriod?->default_weight_pas ?? 30,
            'min_attendance_percent' => $activePeriod?->min_attendance_percent ?? 80,
            'max_unfinished_subjects' => $activePeriod?->max_unfinished_subjects ?? 2,
            'min_attitude_score' => $activePeriod?->min_attitude_score ?? 70,
        ]);
    }
}
