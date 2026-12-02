<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Modules\AccessControl\Queries\UserListQuery;
use Illuminate\Contracts\View\View;

class ShowBackupRestoreController
{
    public function __invoke(UserListQuery $query): View
    {
        return view('access-control.backup', [
            'archives' => $query->backupArchives(),
        ]);
    }
}
