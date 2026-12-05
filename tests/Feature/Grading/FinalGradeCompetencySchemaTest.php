<?php

use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Grading\Models\FinalGrade;
use App\Modules\Students\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

it('memiliki kolom competency_description dan is_competency_customized pada tabel final_grades', function () {
    expect(Schema::hasColumns('final_grades', ['competency_description', 'is_competency_customized']))->toBeTrue();

    $this->seed();

    $assignment = TeachingAssignment::query()->firstOrFail();
    $student = Student::query()->firstOrFail();

    $final = FinalGrade::query()->updateOrCreate(
        [
            'teaching_assignment_id' => $assignment->id,
            'student_id' => $student->id,
        ],
        [
            'rph' => 84,
            'pas' => 86,
            'hpa' => 85,
            'predicate' => 'B',
            'is_passed' => true,
            'competency_description' => 'Menunjukkan penguasaan yang baik dalam strategi dakwah nabi.',
            'is_competency_customized' => true,
        ],
    );

    $fresh = $final->fresh();

    expect($fresh->competency_description)->toBe('Menunjukkan penguasaan yang baik dalam strategi dakwah nabi.')
        ->and($fresh->is_competency_customized)->toBeTrue();
});
