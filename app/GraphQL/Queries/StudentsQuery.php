<?php

namespace App\GraphQL\Queries;

use App\Models\User;

class StudentsQuery
{
    public function __invoke($rootValue, array $args)
    {
        return User::where('role', 'student')->get();
    }
}