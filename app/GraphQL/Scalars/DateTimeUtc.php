<?php

namespace App\GraphQL\Scalars; 

use Carbon\Carbon;
use GraphQL\Error\Error;
use GraphQL\Language\AST\StringValueNode;
use GraphQL\Type\Definition\ScalarType;
use GraphQL\Utils\Utils;

class DateTimeUtc extends ScalarType
{
    public $name = 'DateTimeUtc';
    public $description = 'A datetime string with UTC timezone in ISO 8601 format';

    public function serialize($value)
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d\TH:i:s\Z');
        }
        return $value;
    }

    public function parseValue($value)
    {
        try {
            // Intentar parsear con milisegundos
            if (strpos($value, '.') !== false) {
                return Carbon::createFromFormat('Y-m-d\TH:i:s.u\Z', $value)->setTimezone('UTC');
            }
            // Parsear sin milisegundos
            return Carbon::createFromFormat('Y-m-d\TH:i:s\Z', $value)->setTimezone('UTC');
        } catch (\Exception $e) {
            throw new Error(Utils::printSafeJson($e->getMessage()));
        }
    }

    public function parseLiteral($valueNode, array $variables = null)
    {
        if (!$valueNode instanceof StringValueNode) {
            throw new Error('Query error: Can only parse strings got: '.$valueNode->kind, [$valueNode]);
        }

        return $this->parseValue($valueNode->value);
    }
}