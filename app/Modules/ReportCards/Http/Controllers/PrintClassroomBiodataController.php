<?php

namespace App\Modules\ReportCards\Http\Controllers;

use App\Modules\Academic\Models\Classroom;
use App\Modules\ReportCards\Queries\ReportCardsQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PrintClassroomBiodataController
{
    public function __invoke(Request $request, Classroom $classroom, ReportCardsQuery $query): View
    {
        Gate::authorize('exportReportCards', $classroom);

        $data = $query->get($request->user(), $classroom->id);
        $studentId = $request->integer('santri') ?: null;

        if ($studentId !== null) {
            $data['packets'] = $data['packets']
                ->filter(static fn (array $packet): bool => $packet['student']->id === $studentId)
                ->values();
        }

        return view('pdf.biodata', $data);
    }
}
