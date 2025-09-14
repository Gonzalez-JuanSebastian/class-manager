<?php

namespace App\GraphQL\Scalars;

use GraphQL\Error\Error;
use GraphQL\Language\AST\StringValueNode;
use GraphQL\Type\Definition\ScalarType;
use GraphQL\Utils\Utils;

class DateTime extends ScalarType
{
    public function serialize($value)
    {
        return $value->format('Y-m-d\TH:i:s\Z');
    }

    public function parseValue($value)
    {
        // Aceptar formatos con y sin milisegundos
        if (!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(\.\d{3})?Z$/', $value)) {
            throw new Error("Cannot represent value as DateTime: " . Utils::printSafeJson($value));
        }

        // Eliminar milisegundos si existen
        $value = preg_replace('/\.\d{3}Z$/', 'Z', $value);

        return \Carbon\Carbon::createFromFormat('Y-m-d\TH:i:s\Z', $value);
    }

    public function parseLiteral($valueNode, array $variables = null)
    {
        if (!$valueNode instanceof StringValueNode) {
            throw new Error('Query error: Can only parse strings got: ' . $valueNode->kind, [$valueNode]);
        }

        return $this->parseValue($valueNode->value);
    }
}