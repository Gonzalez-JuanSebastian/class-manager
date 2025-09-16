<?php

namespace App\GraphQL\Queries;

use App\Models\User;

class TeachersQuery
{
    public function __invoke($rootValue, array $args)
    {
        return User::where('role', 'teacher')->get();
    }
}