<?php
// app/Policies/ClassPolicy.php

namespace App\Policies;

use App\Models\ClassModel;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ClassPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, ClassModel $class)
    {
        return $user->isAdmin() || $user->id === $class->user_id;
    }

    public function create(User $user)
    {
        return $user->isAdmin() || $user->isTeacher();
    }

    public function update(User $user, ClassModel $class)
    {
        return $user->isAdmin() || $user->id === $class->user_id;
    }

    public function delete(User $user, ClassModel $class)
    {
        return $user->isAdmin() || $user->id === $class->user_id;
    }
}