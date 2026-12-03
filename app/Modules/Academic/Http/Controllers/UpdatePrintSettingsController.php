<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\UpdatePrintSettingsAction;
use App\Modules\Academic\Http\Requests\UpdatePrintSettingsRequest;
use App\Modules\Academic\Models\AcademicPeriod;
use Illuminate\Http\RedirectResponse;

class UpdatePrintSettingsController
{
    public function __invoke(
        UpdatePrintSettingsRequest $request,
        UpdatePrintSettingsAction $action,
    ): RedirectResponse {
        $period = AcademicPeriod::active();
        if ($period === null) {
            return redirect()
                ->route('report-cards.settings')
                ->withErrors(['period' => 'Periode akademik aktif belum diatur.']);
        }

        $validated = $request->validated();

        $action->execute($period, [
            'report_place' => (string) $validated['report_place'],
            'report_date' => $validated['report_date'] ?? null,
            'top_rank_limit' => (int) $validated['top_rank_limit'],
            'watermark_text' => $validated['watermark_text'] ?? null,
            'show_watermark' => $request->boolean('show_watermark'),
        ]);

        return redirect()
            ->route('report-cards.settings')
            ->with('status', 'Pengaturan cetak rapor berhasil disimpan.');
    }
}
