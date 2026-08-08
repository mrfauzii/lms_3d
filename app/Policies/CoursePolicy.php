<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isDosen();
    }

    public function view(User $user, Course $course): bool
    {
        return $user->id === $course->teacher_id;
    }

    public function create(User $user): bool
    {
        return $user->isDosen();
    }

    public function update(User $user, Course $course): bool
    {
        return $user->id === $course->teacher_id;
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->id === $course->teacher_id;
    }
}
