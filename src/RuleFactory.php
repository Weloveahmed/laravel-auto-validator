<?php

namespace Weloveahmed\AutoValidator;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class RuleFactory
{
    public function __construct(
        protected SchemaReader $reader,
        protected RuleMapper $mapper
    ) {}

    /**
     * Generate rules for the given model and context.
     */
    public function make(string|Model $model, string $context = 'store', mixed $id = null, ?string $profile = null): array
    {
        $columns     = $this->reader->getColumns($model);
        $foreignKeys = $this->reader->getForeignKeys($model);
        $instance    = is_string($model) ? new $model : $model;
        $table       = $instance->getTable();
        $rules       = [];

        // Load Profile Rules
        $profileRules = $profile ? (new ProfileManager())->getProfileRules($profile, $model) : [];

        foreach ($columns as $name => $metadata) {
            $columnRules = $this->mapper->map($metadata, $name, $foreignKeys);

            // Handle Unique Rules (V2: SoftDeletes & Tenancy)
            if ($metadata['unique']) {
                $uniqueRule = Rule::unique($table, $name);

                if ($context === 'update' && $id) {
                    $uniqueRule->ignore($id);
                }

                // V2: SoftDeletes awareness
                if (in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses_recursive($instance))) {
                    $uniqueRule->whereNull('deleted_at');
                }

                // V2: Multi-tenant support
                if ($this->isTenancyEnabled()) {
                    $resolver = app(Contracts\TenantResolver::class);
                    if ($resolver->enabled()) {
                        $uniqueRule->where($resolver->tenantKeyName(), $resolver->tenantId());
                    }
                }

                $columnRules[] = $uniqueRule;
            }

            // Merge Profile Rules
            if (isset($profileRules[$name])) {
                $columnRules = array_merge($columnRules, (array) $profileRules[$name]);
            }

            $rules[$name] = array_filter($columnRules);
        }

        return $rules;
    }

    protected function isTenancyEnabled(): bool
    {
        return app()->bound(Contracts\TenantResolver::class);
    }
}
