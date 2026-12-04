<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\AcademicPeriod;
use Illuminate\Support\Facades\DB;

class SaveAcademicPeriodAction
{
    public function __construct(
        private readonly SwitchAcademicPeriodAction $switchPeriod,
    ) {}

    /**
     * Simpan atau aktifkan periode akademik beserta bobot dan syarat kenaikan kelas.
     *
     * @param  array{academic_year: string, semester: string, default_weight_nh: int, default_weight_pts: int, default_weight_pas: int, min_attendance_percent: int, max_unfinished_subjects: int, min_attitude_score: int}  $data
     */
    public function execute(array $data): AcademicPeriod
    {
        return DB::transaction(function () use ($data): AcademicPeriod {
            $period = AcademicPeriod::query()->updateOrCreate(
                [
                    'academic_year' => $data['academic_year'],
                    'semester' => $data['semester'],
                ],
                [
                    'default_weight_nh' => $data['default_weight_nh'],
                    'default_weight_pts' => $data['default_weight_pts'],
                    'default_weight_pas' => $data['default_weight_pas'],
                    'min_attendance_percent' => $data['min_attendance_percent'],
                    'max_unfinished_subjects' => $data['max_unfinished_subjects'],
                    'min_attitude_score' => $data['min_attitude_score'],
                ],
            );

            return $this->switchPeriod->execute($period, allowUninitializedYear: true);
        });
    }
}
