<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Actions\CompleteInitialSetupAction;
use App\Modules\AccessControl\Http\Requests\CompleteInitialSetupRequest;
use Illuminate\Http\RedirectResponse;

class StoreInitialSetupController
{
    public function __invoke(CompleteInitialSetupRequest $request, CompleteInitialSetupAction $action): RedirectResponse
    {
        $action->execute(
            $request->validated(),
            $request->file('app_logo_file'),
        );

        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('status', 'Aktivasi awal lembaga berhasil. Selamat menggunakan aplikasi Rapor Digital!');
    }
}
