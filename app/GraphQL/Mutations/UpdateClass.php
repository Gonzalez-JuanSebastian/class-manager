<?php

namespace App\GraphQL\Mutations;

use App\Models\ClassModel;

class UpdateClass
{
    public function __invoke($rootValue, array $args)
    {
        $class = ClassModel::findOrFail($args['id']);
        $input = $args['input'];
        
        // Actualizar los campos básicos
        $class->update([
            'title' => $input['title'] ?? $class->title,
            'description' => $input['description'] ?? $class->description,
            'date' => $input['date'] ?? $class->date,
            'duration_minutes' => $input['duration_minutes'] ?? $class->duration_minutes,
            'teacher_id' => $input['teacher_id'] ?? $class->teacher_id,
        ]);

        // Actualizar estudiantes si se proporcionan
        if (isset($input['student_ids'])) {
            $class->students()->sync($input['student_ids']);
        }

        return $class->load('teacher', 'students');
    }
}