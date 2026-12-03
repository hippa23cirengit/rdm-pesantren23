<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Actions\UpdateSchoolProfileAction;
use App\Modules\Academic\Http\Requests\UpdateSchoolProfileRequest;
use Illuminate\Http\RedirectResponse;

class UpdateSchoolProfileController
{
    public function __invoke(UpdateSchoolProfileRequest $request, UpdateSchoolProfileAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()
            ->route('academic.school')
            ->with('status', 'Profil madrasah berhasil diperbarui.');
    }
}
