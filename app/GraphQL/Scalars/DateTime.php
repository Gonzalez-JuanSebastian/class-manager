<?php

namespace App\GraphQL\Scalars;

use Carbon\Carbon;
use GraphQL\Error\Error;
use GraphQL\Language\AST\StringValueNode;
use GraphQL\Type\Definition\ScalarType;
use GraphQL\Utils\Utils;

class DateTime extends ScalarType
{
    public function serialize($value)
    {
        // Asegurarse de que el valor es una instancia de Carbon
        if ($value instanceof Carbon) {
            return $value->toISOString();
        }

        // Si no es Carbon, intentar convertirlo
        return Carbon::parse($value)->toISOString();
    }

    public function parseValue($value)
    {
        try {
            // Manejar múltiples formatos de fecha
            if (is_string($value)) {
                // Eliminar cualquier milisegundo y la 'Z' final si existe
                $value = preg_replace(['/\.\d{3}Z$/', '/Z$/'], '', $value);
                
                // Añadir segundos si no están presentes
                if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $value)) {
                    $value .= ':00';
                }
                
                // Asegurar el formato completo
                if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}$/', $value)) {
                    $value .= 'Z'; // Añadir Z para indicar UTC
                }
            }

            return Carbon::parse($value);
        } catch (\Exception $e) {
            throw new Error(Utils::printSafeJson($e->getMessage()));
        }
    }

    public function parseLiteral($valueNode, array $variables = null)
    {
        if (!$valueNode instanceof StringValueNode) {
            throw new Error('Query error: Can only parse strings got: '.$valueNode->kind, [$valueNode]);
        }

        try {
            return $this->parseValue($valueNode->value);
        } catch (\Exception $e) {
            throw new Error(Utils::printSafeJson($e->getMessage()));
        }
    }
}