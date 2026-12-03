<?php

namespace App\Modules\Homeroom\Actions;

use App\Modules\Academic\Models\Classroom;
use App\Modules\Homeroom\Models\StudentAchievement;

class StoreStudentAchievementAction
{
    /**
     * Catat prestasi akademik atau non-akademik santri untuk lembar rapor.
     *
     * @param  array{student_id: int, type: string, title: string, year: string}  $data
     */
    public function execute(Classroom $classroom, array $data): StudentAchievement
    {
        return StudentAchievement::query()->create([
            'academic_period_id' => $classroom->academic_period_id,
            'classroom_id' => $classroom->id,
            'student_id' => $data['student_id'],
            'type' => $data['type'],
            'title' => $data['title'],
            'year' => $data['year'],
        ]);
    }
}
