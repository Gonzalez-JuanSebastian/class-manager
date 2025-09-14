<?php

namespace App\GraphQL\Mutations;

use App\Models\ClassModel;
use Illuminate\Support\Facades\Auth;

class CreateClass
{
    public function __invoke($root, array $args)
    {
        // Obtener el usuario autenticado
        $user = Auth::user();
        
        // Crear la clase
        $class = ClassModel::create([
            'title' => $args['title'],
            'description' => $args['description'] ?? null,
            'date' => $args['date'],
            'duration_minutes' => $args['duration_minutes'],
            'user_id' => $user->id,
        ]);

        return $class;
    }
}