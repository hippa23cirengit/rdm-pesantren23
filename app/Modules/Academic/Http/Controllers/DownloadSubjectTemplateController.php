<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadSubjectTemplateController
{
    public function __invoke(): StreamedResponse
    {
        Gate::authorize('academic.subjects.manage');

        $groups = SubjectGroup::query()->orderBy('sort_order')->pluck('name')->implode(' / ');
        $existingRows = Subject::query()
            ->with('group:id,name')
            ->orderBy('grade_level')
            ->orderBy('code')
            ->get()
            ->map(static fn (Subject $subject): array => [
                $subject->code,
                $subject->name,
                $subject->group?->name ?? 'Umum',
                $subject->grade_level,
                $subject->kkm,
            ])
            ->all();

        $hintGroups = $groups !== '' ? "Kelompok tersedia: {$groups}." : 'Kelompok baru akan dibuat otomatis.';

        return XlsxWorkbook::download(
            filename: 'Template-Import-Mapel.xlsx',
            title: 'TEMPLATE IMPORT MATA PELAJARAN & KKM — RDM MTS PERSIS 23',
            subtitle: "Isi mulai baris ke-5. Tingkat diisi VII / VIII / IX. {$hintGroups}",
            headers: [
                'Kode Mapel *',
                'Nama Mata Pelajaran *',
                'Kelompok Mapel *',
                'Tingkat * (VII/VIII/IX)',
                'KKM * (0-100)',
            ],
            rows: $existingRows,
            emptyBorderedRows: 25,
            textColumns: [0],
        );
    }
}
