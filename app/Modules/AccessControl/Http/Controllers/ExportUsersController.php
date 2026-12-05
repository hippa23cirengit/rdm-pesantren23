<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Models\User;
use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\AccessControl\Queries\UserListQuery;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportUsersController
{
    public function __invoke(Request $request, UserListQuery $query): StreamedResponse
    {
        Gate::authorize('access_control.users.manage');

        $rawSearch = $request->query('q');
        $keyword = is_string($rawSearch) ? trim($rawSearch) : '';

        $rows = $query->users($keyword)
            ->map(static fn (User $user): array => [
                $user->name,
                $user->email,
                $user->nuptk ?? '',
                $user->nik ?? '',
                $user->is_active ? 'YA' : 'TIDAK',
            ])
            ->all();

        $schoolTitle = Str::upper(SchoolProfile::current()->name);

        return XlsxWorkbook::download(
            filename: 'Export-Data-Guru-Staf.xlsx',
            title: "EXPORT DATA GURU & STAF — {$schoolTitle}",
            subtitle: 'Struktur kolom sama dengan Template Import Excel. Dapat diedit lalu diimpor ulang melalui menu Import Excel.',
            headers: DownloadUserTemplateController::HEADERS,
            rows: $rows,
            emptyBorderedRows: 0,
            textColumns: DownloadUserTemplateController::TEXT_COLUMNS,
        );
    }
}
