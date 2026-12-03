<?php

namespace App\Modules\Students\Policies;

use App\Models\User;
use App\Modules\Students\Models\Student;

class StudentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('students.records.manage');
    }

    public function view(User $user, Student $student): bool
    {
        return $user->can('students.records.manage');
    }

    public function create(User $user): bool
    {
        return $user->can('students.records.manage');
    }

    public function update(User $user, Student $student): bool
    {
        return $user->can('students.records.manage');
    }
}
