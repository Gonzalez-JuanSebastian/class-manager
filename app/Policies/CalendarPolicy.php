<?php
// app/Policies/CalendarPolicy.php

namespace App\Policies;

use App\Models\Calendar;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CalendarPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, Calendar $calendar)
    {
        return $user->isAdmin() || $user->id === $calendar->class->user_id;
    }

    public function create(User $user)
    {
        return $user->isAdmin() || $user->isTeacher();
    }

    public function update(User $user, Calendar $calendar)
    {
        return $user->isAdmin() || $user->id === $calendar->class->user_id;
    }

    public function delete(User $user, Calendar $calendar)
    {
        return $user->isAdmin() || $user->id === $calendar->class->user_id;
    }
}