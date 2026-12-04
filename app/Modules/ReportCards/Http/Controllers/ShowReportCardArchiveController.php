<?php

namespace App\Modules\ReportCards\Http\Controllers;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\ReportCards\Queries\ReportCardsQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShowReportCardArchiveController
{
    public function __invoke(Request $request, ReportCardsQuery $query): View
    {
        $archivePeriods = AcademicPeriod::query()
            ->where('is_active', false)
            ->whereHas('classrooms')
            ->orderByDesc('academic_year')
            ->orderByDesc('semester')
            ->get();

        if ($archivePeriods->isEmpty()) {
            return view('report-cards.archive', [
                'archivePeriods' => $archivePeriods,
                'activePeriod' => null,
                'classroom' => null,
                'gradeLevels' => collect(),
                'selectedGradeLevel' => null,
                'filteredClassrooms' => collect(),
                'filteredPackets' => collect(),
                'assignments' => collect(),
                'ledgerRows' => collect(),
                'search' => '',
            ]);
        }

        $requestedPeriodId = $request->integer('periode') ?: null;
        $selectedPeriod = $requestedPeriodId !== null
            ? ($archivePeriods->firstWhere('id', $requestedPeriodId) ?? $archivePeriods->first())
            : $archivePeriods->first();

        $gradeLevel = $request->string('tingkat')->trim()->value() ?: null;
        $classroomId = $request->integer('kelas') ?: null;
        $search = $request->string('q')->trim()->value() ?: null;

        $data = $query->get(
            $request->user(),
            $classroomId,
            null,
            $gradeLevel,
            $search,
            $selectedPeriod->id,
        );

        return view('report-cards.archive', array_merge($data, [
            'archivePeriods' => $archivePeriods,
        ]));
    }
}
