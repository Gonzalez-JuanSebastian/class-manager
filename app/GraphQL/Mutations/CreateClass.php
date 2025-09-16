<?php

namespace App\GraphQL\Mutations;

use App\Models\ClassModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CreateClass
{
    public function __invoke($root, array $args)
    {
        // Agregar el user_id del usuario autenticado
        $args['user_id'] = Auth::id();

        // Convertir la fecha de string a Carbon
        $args['date'] = Carbon::parse($args['date']);

        $class = ClassModel::create($args);

        if (isset($args['student_ids'])) {
            $class->students()->sync($args['student_ids']);
        }

        return $class;
    }
}