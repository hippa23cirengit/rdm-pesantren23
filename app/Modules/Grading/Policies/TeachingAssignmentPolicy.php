<?php

namespace App\Modules\Grading\Policies;

use App\Models\User;
use App\Modules\Academic\Models\TeachingAssignment;

class TeachingAssignmentPolicy
{
    public function view(User $user, TeachingAssignment $assignment): bool
    {
        return $assignment->teacher_id === $user->id
            || $user->can('academic.subjects.manage')
            || $user->can('homeroom.progress.view');
    }

    public function update(User $user, TeachingAssignment $assignment): bool
    {
        if (! $user->can('grading.scores.input')) {
            return false;
        }

        return $assignment->teacher_id === $user->id
            || $user->can('academic.subjects.manage');
    }

    public function unlock(User $user, TeachingAssignment $assignment): bool
    {
        return $user->can('grading.scores.unlock');
    }
}
