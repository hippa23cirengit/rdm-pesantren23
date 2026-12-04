<?php

namespace App\Modules\Students\Actions;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Models\StudentEnrollment;
use App\Modules\Students\Models\StudentMutation;
use Illuminate\Support\Facades\DB;

class RecordStudentMutationAction
{
    /**
     * Catat santri mutasi keluar, berhenti, atau lulus serta nonaktifkan penempatan kelasnya.
     *
     * @param  array{category: string, mutation_date: string, destination_school?: ?string, letter_number?: ?string, reason?: ?string}  $data
     */
    public function execute(Student $student, ?AcademicPeriod $period, array $data): StudentMutation
    {
        return DB::transaction(function () use ($student, $period, $data): StudentMutation {
            $activeEnrollment = $student->enrollments()
                ->with('classroom:id,name')
                ->where('is_active', true)
                ->latest('id')
                ->first();

            $newStatus = $data['category'] === 'graduated' ? 'graduated' : 'transferred';

            $student->update(['status' => $newStatus]);

            StudentEnrollment::query()
                ->where('student_id', $student->id)
                ->when($period !== null, static fn ($q) => $q->where('academic_period_id', $period->id))
                ->where('is_active', true)
                ->update(['is_active' => false]);

            return StudentMutation::query()->create([
                'student_id' => $student->id,
                'academic_period_id' => $period?->id,
                'last_classroom_name' => $activeEnrollment?->classroom?->name ?? '—',
                'category' => $data['category'],
                'mutation_date' => $data['mutation_date'],
                'destination_school' => $data['destination_school'] ?? null,
                'letter_number' => $data['letter_number'] ?? null,
                'reason' => $data['reason'] ?? null,
            ]);
        });
    }
}
