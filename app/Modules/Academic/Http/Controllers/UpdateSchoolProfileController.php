<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\UpdateSchoolProfileAction;
use App\Modules\Academic\Http\Requests\UpdateSchoolProfileRequest;
use Illuminate\Http\RedirectResponse;

class UpdateSchoolProfileController
{
    public function __invoke(UpdateSchoolProfileRequest $request, UpdateSchoolProfileAction $action): RedirectResponse
    {
        $school = $action->execute(
            $request->validated(),
            $request->file('app_logo_file'),
        );

        return redirect()
            ->route('academic.school')
            ->with('status', "Profil {$school->resolvedInstitutionLabel()} berhasil diperbarui.");
    }
}
