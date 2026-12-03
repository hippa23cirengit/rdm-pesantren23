<?php

namespace App\Modules\Grading\Actions;

use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateAssignmentWeightsAction
{
    public function __construct(private readonly CalculateFinalGradeAction $calculator) {}

    /**
     * Simpan rasio bobot nilai dan hitung ulang nilai akhir santri.
     *
     * @param  array{weekly_hours: int, weight_nh: int, weight_pts: int, weight_pas: int}  $data
     */
    public function execute(TeachingAssignment $assignment, array $data): TeachingAssignment
    {
        if ($assignment->status === 'submitted') {
            throw ValidationException::withMessages([
                'status' => 'Nilai sudah dikirim dan dikunci. Buka kunci terlebih dahulu untuk mengubah bobot.',
            ]);
        }

        return DB::transaction(function () use ($assignment, $data): TeachingAssignment {
            $assignment->update([
                'weekly_hours' => $data['weekly_hours'],
                'weight_nh' => $data['weight_nh'],
                'weight_pts' => $data['weight_pts'],
                'weight_pas' => $data['weight_pas'],
            ]);

            $this->calculator->execute($assignment);

            return $assignment;
        });
    }
}
