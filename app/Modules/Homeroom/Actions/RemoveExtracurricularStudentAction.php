<?php

namespace App\Modules\Homeroom\Actions;

use App\Modules\Homeroom\Models\Extracurricular;
use App\Modules\Homeroom\Models\StudentExtracurricular;

class RemoveExtracurricularStudentAction
{
    /**
     * Keluarkan santri dari daftar peserta kegiatan ekstrakurikuler pada periode terkait.
     */
    public function execute(Extracurricular $extracurricular, StudentExtracurricular $record): void
    {
        abort_unless((int) $record->extracurricular_id === (int) $extracurricular->id, 404);

        $record->delete();
    }
}
