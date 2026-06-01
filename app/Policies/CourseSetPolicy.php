<?php

namespace App\Policies;

use App\Models\CourseSet;
use App\Models\User;

class CourseSetPolicy
{
    public function viewAny(User $user): bool { return true; }
    public function view(User $user, CourseSet $courseSet): bool { return true; }
    public function create(User $user): bool { return true; }
    public function update(User $user, CourseSet $courseSet): bool { return true; }
    public function delete(User $user, CourseSet $courseSet): bool { return true; }
    public function deleteAny(User $user): bool { return true; }
}
