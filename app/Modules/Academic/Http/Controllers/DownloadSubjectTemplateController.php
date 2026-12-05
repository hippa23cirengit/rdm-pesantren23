<?php

namespace App\Modules\Academic\Http\Controllers;

use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\Academic\Models\Subject;
use App\Modules\Academic\Models\SubjectGroup;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadSubjectTemplateController
{
    public function __invoke(): StreamedResponse
    {
        Gate::authorize('academic.subjects.manage');

        $groups = SubjectGroup::query()->orderBy('sort_order')->pluck('name')->implode(' / ');
        $existingRows = [];

        Subject::query()
            ->with(['group:id,name', 'gradeLevels'])
            ->orderBy('code')
            ->get()
            ->each(static function (Subject $subject) use (&$existingRows): void {
                $levels = $subject->orderedGradeLevels();
                $groupName = $subject->group?->name ?? 'Umum';

                if ($levels->isEmpty()) {
                    return;
                }

                if ($levels->pluck('kkm')->unique()->count() === 1) {
                    $existingRows[] = [
                        $subject->code,
                        $subject->name,
                        $groupName,
                        $levels->pluck('grade_level')->implode(', '),
                        (int) $levels->first()->kkm,
                    ];

                    return;
                }

                foreach ($levels as $level) {
                    $existingRows[] = [
                        $subject->code,
                        $subject->name,
                        $groupName,
                        $level->grade_level,
                        (int) $level->kkm,
                    ];
                }
            });

        $hintGroups = $groups !== '' ? "Kelompok tersedia: {$groups}." : 'Kelompok baru akan dibuat otomatis.';
        $schoolTitle = Str::upper(SchoolProfile::current()->name);

        return XlsxWorkbook::download(
            filename: 'Template-Import-Mapel.xlsx',
            title: "TEMPLATE IMPORT MATA PELAJARAN & KKM — {$schoolTitle}",
            subtitle: "Isi mulai baris ke-5. Tingkat diisi VII / VIII / IX atau pisahkan koma (mis. VII, VIII, IX). {$hintGroups}",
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
