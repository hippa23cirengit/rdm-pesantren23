<?php

namespace App\Modules\Homeroom\Policies;

use App\Models\User;
use App\Modules\Academic\Models\Classroom;

class ClassroomPolicy
{
    public function manage(User $user, Classroom $classroom): bool
    {
        return $classroom->homeroom_teacher_id === $user->id
            || $user->can('academic.subjects.manage');
    }
}
