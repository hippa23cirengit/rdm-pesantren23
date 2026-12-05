<?php

namespace App\Modules\AccessControl\Http\Controllers;

use App\Models\User;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadUserTemplateController
{
    public function __invoke(): StreamedResponse
    {
        Gate::authorize('access_control.users.manage');

        $defaultPassword = User::resolvedDefaultPassword();

        return XlsxWorkbook::download(
            filename: 'Template-Import-Guru-Staf.xlsx',
            title: 'TEMPLATE IMPORT AKUN GURU & STAF — RDM MTS PERSIS 23',
            subtitle: "Isi mulai baris ke-5. Kata sandi bawaan otomatis {$defaultPassword}. Penugasan mapel/wali kelas/admin diatur pada menu masing-masing.",
            headers: [
                'Nama Lengkap *',
                'Alamat Email *',
                'NUPTK',
                'NIK',
                'Status Aktif (YA/TIDAK)',
            ],
            rows: [],
            emptyBorderedRows: 30,
            textColumns: [2, 3],
        );
    }
}
