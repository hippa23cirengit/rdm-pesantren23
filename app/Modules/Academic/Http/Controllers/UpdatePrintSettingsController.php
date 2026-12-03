<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\UpdatePrintSettingsAction;
use App\Modules\Academic\Http\Requests\UpdatePrintSettingsRequest;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\SchoolProfile;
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
        $isReset = $request->boolean('reset_defaults');
        $school = SchoolProfile::current();

        $action->execute(
            $period,
            $school,
            array_merge($validated, [
                'reset_defaults' => $isReset,
                'show_watermark' => $request->boolean('show_watermark'),
                'print_show_attachment_watermark' => $request->boolean('print_show_attachment_watermark'),
            ]),
            $request->file('print_logo_left_file'),
            $request->file('print_logo_right_file'),
        );

        $message = $isReset
            ? 'Pengaturan template cetak dikembalikan ke standar bawaan.'
            : 'Pengaturan cetak rapor berhasil disimpan.';

        return redirect()
            ->route('report-cards.settings')
            ->with('status', $message);
    }
}
