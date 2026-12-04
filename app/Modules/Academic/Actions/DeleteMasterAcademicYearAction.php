<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\AcademicPeriod;
use Illuminate\Validation\ValidationException;

class DeleteMasterAcademicYearAction
{
    /**
     * Hapus periode tahun pelajaran berstatus Terdaftar yang belum aktif dan belum memiliki rombel.
     */
    public function execute(AcademicPeriod $period): void
    {
        if ($period->is_active || $period->classrooms()->exists()) {
            throw ValidationException::withMessages([
                'period' => 'Periode yang sedang aktif atau sudah memiliki data rombel tidak dapat dihapus.',
            ]);
        }

        $period->delete();
    }
}
