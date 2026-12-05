<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Models\User;
use App\Modules\AccessControl\Actions\ImportUsersAction;
use App\Modules\AccessControl\Http\Requests\ImportUsersRequest;
use Illuminate\Http\RedirectResponse;

class ImportUsersController
{
    public function __invoke(ImportUsersRequest $request, ImportUsersAction $action): RedirectResponse
    {
        $file = $request->file('excel_file');
        $stats = $action->execute(
            $file->getPathname(),
            $file->getClientOriginalExtension(),
            $request->user(),
        );

        $defaultPassword = User::resolvedDefaultPassword();

        return redirect()
            ->route('users.index')
            ->with('status', "Impor Excel selesai: {$stats['created']} akun baru ditambahkan dan {$stats['updated']} akun diperbarui (sandi bawaan: {$defaultPassword}).");
    }
}
