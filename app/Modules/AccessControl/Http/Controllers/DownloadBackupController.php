<?php

namespace App\Modules\AccessControl\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DownloadBackupController
{
    public function __invoke(string $filename): BinaryFileResponse
    {
        Gate::authorize('access_control.users.manage');

        abort_unless(preg_match('/^[A-Za-z0-9._-]+\.rdm$/', $filename) === 1, 404);

        $path = storage_path('app/backups'.DIRECTORY_SEPARATOR.$filename);
        abort_unless(File::exists($path), 404);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/json',
        ]);
    }
}
