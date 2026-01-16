<?php

namespace Weloveahmed\AutoValidator;

class RuleMapper
{
    /**
     * Map DB column metadata to Laravel validation rules.
     */
    public function map(array $column, string $name, array $foreignKeys = []): array
    {
        $rules = [];

        // Required / Nullable
        if ($column['nullable']) {
            $rules[] = 'nullable';
        } else {
            // Only add required if it doesn't have a default value or is not an auto-increment (usually handled by ignore)
            if ($column['default'] === null) {
                $rules[] = 'required';
            }
        }

        // Type Mapping
        $rules = array_merge($rules, $this->mapType($column['type'], $column['length']));

        // Foreign Keys
        if (isset($foreignKeys[$name])) {
            $rules[] = "exists:{$foreignKeys[$name]['table']},{$foreignKeys[$name]['column']}";
        }

        return $rules;
    }

    /**
     * Map specific database types to Laravel rules.
     */
    protected function mapType(string $type, ?int $length): array
    {
        return match ($type) {
            'string', 'text', 'guid', 'varchar' => ['string', $length ? "max:{$length}" : null],
            'integer', 'bigint', 'smallint', 'int' => ['integer'],
            'decimal', 'float', 'numeric' => ['numeric'],
            'boolean', 'bool'  => ['boolean'],
            'date'             => ['date'],
            'datetime', 'datetimetz', 'timestamp' => ['date'],
            'json'             => ['array'],
            default            => [],
        };
    }
}
