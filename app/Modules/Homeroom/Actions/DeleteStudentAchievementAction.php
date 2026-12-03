<?php

namespace App\Modules\Homeroom\Actions;

use App\Modules\Homeroom\Models\StudentAchievement;

class DeleteStudentAchievementAction
{
    public function execute(StudentAchievement $achievement): void
    {
        $achievement->delete();
    }
}
