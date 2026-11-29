<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isTutor();
    }

    public function create(User $user): bool
    {
        return $user->isTutor();
    }

    public function view(User $user, Student $student): bool
    {
        return $user->isTutor() && $student->user_id === $user->id;
    }

    public function update(User $user, Student $student): bool
    {
        return $this->view($user, $student) && ! $student->student_account_id && ! $student->collaboration_ended_at;
    }

    public function invite(User $user, Student $student): bool
    {
        return $this->update($user, $student);
    }

    public function viewDetails(User $user, Student $student): bool
    {
        return $this->view($user, $student) && ! $student->collaboration_ended_at;
    }

    public function endCollaboration(User $user, Student $student): bool
    {
        return $this->view($user, $student);
    }
}
