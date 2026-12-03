<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\AcademicPeriod;

class UpdatePrintSettingsAction
{
    /**
     * Simpan pengaturan cetak rapor dan titimangsa pada periode aktif.
     *
     * @param  array{report_place: string, report_date: ?string, top_rank_limit: int, watermark_text: ?string, show_watermark: bool}  $data
     */
    public function execute(AcademicPeriod $period, array $data): AcademicPeriod
    {
        $period->update($data);

        return $period;
    }
}
