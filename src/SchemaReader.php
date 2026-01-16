<?php

namespace Weloveahmed\AutoValidator;

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;

class SchemaReader
{
    /**
     * Get column metadata for a given model.
     *
     * @param string|Model $model
     * @return array
     */
    public function getColumns(string|Model $model): array
    {
        $instance = is_string($model) ? new $model : $model;
        $table    = $instance->getTable();

        // Use Laravel native schema introspection (v11+)
        $columns = Schema::getColumns($table);
        $indexes = Schema::getIndexes($table);

        $metadata = [];
        $ignoreColumns = config('auto-validator.ignore_columns', []);

        foreach ($columns as $column) {
            $name = $column['name'];

            if (in_array($name, $ignoreColumns)) {
                continue;
            }

            $metadata[$name] = [
                'type'     => $this->normalizeType($column['type']),
                'length'   => $this->extractLength($column['type']),
                'nullable' => $column['nullable'],
                'default'  => $column['default'],
                'unique'   => $this->isUnique($name, $indexes),
            ];
        }

        return $metadata;
    }

    /**
     * Normalize type name.
     */
    protected function normalizeType(string $type): string
    {
        $type = strtolower($type);
        if (str_contains($type, 'int')) return 'integer';
        if (str_contains($type, 'char') || str_contains($type, 'text') || str_contains($type, 'string')) return 'string';
        if (str_contains($type, 'decimal') || str_contains($type, 'float') || str_contains($type, 'numeric') || str_contains($type, 'double')) return 'decimal';
        if (str_contains($type, 'bool') || $type === 'tinyint(1)') return 'boolean';
        if (str_contains($type, 'date') || str_contains($type, 'time') || str_contains($type, 'timestamp')) return 'date';
        return 'string';
    }

    /**
     * Extract length if available (e.g., varchar(255) -> 255).
     */
    protected function extractLength(string $type): ?int
    {
        if (preg_match('/\((\d+)\)/', $type, $matches)) {
            return (int) $matches[1];
        }
        return null;
    }

    /**
     * Check if a column has a unique index.
     */
    protected function isUnique(string $column, array $indexes): bool
    {
        foreach ($indexes as $index) {
            if ($index['unique'] && count($index['columns']) === 1 && $index['columns'][0] === $column) {
                return true;
            }
        }
        return false;
    }

    /**
     * Get foreign key constraints for a table.
     */
    public function getForeignKeys(string|Model $model): array
    {
        $instance = is_string($model) ? new $model : $model;
        $table    = $instance->getTable();
        $keys     = Schema::getForeignKeys($table);

        $foreignKeys = [];
        foreach ($keys as $key) {
            if (count($key['columns']) === 1) {
                $foreignKeys[$key['columns'][0]] = [
                    'table'  => $key['foreign_table'],
                    'column' => $key['foreign_columns'][0],
                ];
            }
        }

        return $foreignKeys;
    }
}
