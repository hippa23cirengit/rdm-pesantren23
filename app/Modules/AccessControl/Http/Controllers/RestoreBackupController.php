<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Actions\RestoreBackupAction;
use App\Modules\AccessControl\Http\Requests\RestoreBackupRequest;
use Illuminate\Http\RedirectResponse;

class RestoreBackupController
{
    public function __invoke(RestoreBackupRequest $request, RestoreBackupAction $action): RedirectResponse
    {
        $content = $request->file('backup_file')->get();
        if (! is_string($content)) {
            return redirect()
                ->route('access-control.backup')
                ->withErrors(['backup_file' => 'Gagal membaca isi file cadangan.']);
        }

        $action->execute($content, $request->user());

        return redirect()
            ->route('access-control.backup')
            ->with('status', 'Data berhasil dipulihkan dari file cadangan.');
    }
}
