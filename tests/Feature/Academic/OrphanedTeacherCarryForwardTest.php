<?php

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\TeachingAssignment;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(DatabaseMigrations::class);

it('tetap dapat berpindah semester meski rombel atau pengampu periode sumber memiliki id guru yatim yang sudah tidak ada di users', function () {
    $this->seed();
    $proktor = User::query()->where('email', 'proktor@contoh.test')->firstOrFail();
    $ganjil = AcademicPeriod::active();
    expect($ganjil)->not->toBeNull();

    $c7a = Classroom::query()->where('academic_period_id', $ganjil->id)->where('name', 'VII A')->firstOrFail();
    $assignment = TeachingAssignment::query()->where('classroom_id', $c7a->id)->firstOrFail();

    Schema::withoutForeignKeyConstraints(function () use ($c7a, $assignment): void {
        DB::table('classrooms')->where('id', $c7a->id)->update(['homeroom_teacher_id' => 999999]);
        DB::table('teaching_assignments')->where('id', $assignment->id)->update(['teacher_id' => 999998]);
    });

    $this->actingAs($proktor)
        ->post(route('academic.periods.activate-selection'), [
            'academic_year' => $ganjil->academic_year,
            'semester' => 'genap',
        ])
        ->assertRedirect(route('academic.index'));

    $genap = AcademicPeriod::active();
    expect($genap?->semester)->toBe('genap');

    $c7aGenap = Classroom::query()->where('academic_period_id', $genap->id)->where('name', 'VII A')->firstOrFail();
    $assignmentGenap = TeachingAssignment::query()->where('classroom_id', $c7aGenap->id)->where('subject_id', $assignment->subject_id)->firstOrFail();

    expect($c7aGenap->homeroom_teacher_id)->toBeNull()
        ->and($assignmentGenap->teacher_id)->toBeNull();
});
