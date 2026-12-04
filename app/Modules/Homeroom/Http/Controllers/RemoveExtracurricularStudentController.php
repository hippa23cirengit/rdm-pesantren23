<?php

namespace App\Modules\Homeroom\Http\Controllers;

use App\Modules\Homeroom\Actions\RemoveExtracurricularStudentAction;
use App\Modules\Homeroom\Models\Extracurricular;
use App\Modules\Homeroom\Models\StudentExtracurricular;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RemoveExtracurricularStudentController
{
    public function __invoke(
        Request $request,
        Extracurricular $extracurricular,
        StudentExtracurricular $record,
        RemoveExtracurricularStudentAction $action,
    ): RedirectResponse {
        $user = $request->user();
        abort_unless(
            $user !== null && $extracurricular->coordinator_id === $user->id,
            403,
        );

        $studentName = $record->student?->name ?? 'Santri';
        $action->execute($extracurricular, $record);

        return redirect()
            ->route('homeroom.extracurricular-duty', ['ekskul' => $extracurricular->id])
            ->with('status', 'Santri "'.$studentName.'" berhasil dikeluarkan dari '.$extracurricular->name.'.');
    }
}
