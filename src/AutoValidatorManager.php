<?php

namespace Weloveahmed\AutoValidator;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AutoValidatorManager
{
    protected string|Model $model;
    protected string $context = 'store';
    protected mixed $id = null;
    protected ?string $profile = null;

    protected HookManager $hookManager;

    protected bool $softDeletes = false;

    public function __construct(protected Application $app)
    {
        $this->hookManager = new HookManager();
    }

    public function hooks(): HookManager
    {
        return $this->hookManager;
    }

    /**
     * Set the model for validation.
     */
    public function for(string|Model $model): self
    {
        $this->model = $model;

        // Auto-detect SoftDeletes
        $instance = is_string($model) ? new $model : $model;
        $this->softDeletes = in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses_recursive($instance));

        return $this;
    }

    /**
     * Explicitly enable/disable SoftDeletes unique awareness.
     */
    public function softDeletes(bool $enabled = true): self
    {
        $this->softDeletes = $enabled;
        return $this;
    }

    /**
     * Enter bulk validation mode.
     */
    public function bulk(): BulkValidator
    {
        return new BulkValidator($this->rules());
    }

    /**
     * Use store context.
     */
    public function store(): self
    {
        $this->context = 'store';
        return $this;
    }

    /**
     * Use update context with an optional ID.
     */
    public function update(mixed $id = null): self
    {
        $this->context = 'update';
        $this->id = $id;
        return $this;
    }

    /**
     * Apply a specific validation profile (V2 feature, placeholder for V1).
     */
    public function profile(string $name): self
    {
        $this->profile = $name;
        return $this;
    }

    /**
     * Get the generated rules.
     */
    public function rules(): array
    {
        $cacheKey = $this->getCacheKey();

        if (config('auto-validator.cache.enabled') && Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $factory = new RuleFactory(new SchemaReader(), new RuleMapper());
        $rules   = $factory->make($this->model, $this->context, $this->id, $this->profile);

        // Hook: afterRuleMap
        $rules = $this->hookManager->dispatch('afterRuleMap', $rules);

        // Merge Overrides
        $rules = $this->mergeOverrides($rules);

        if (config('auto-validator.cache.enabled')) {
            Cache::put($cacheKey, $rules, config('auto-validator.cache.ttl'));
        }

        return $rules;
    }

    /**
     * Validate data directly and return validated data.
     */
    public function validate(array $data): array
    {
        return Validator::make($data, $this->rules(), $this->messages(), $this->attributes())->validate();
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [];
    }

    /**
     * Get custom validation attributes.
     */
    public function attributes(): array
    {
        return [];
    }

    /**
     * Merge manual overrides from the application.
     */
    protected function mergeOverrides(array $generatedRules): array
    {
        $modelClass = is_string($this->model) ? $this->model : get_class($this->model);
        $shortName  = (new \ReflectionClass($modelClass))->getShortName();
        $overrideFile = config('auto-validator.overrides_path') . "/{$shortName}.php";

        if (file_exists($overrideFile)) {
            $overrides = include $overrideFile;
            if (is_array($overrides)) {
                return array_merge($generatedRules, $overrides);
            }
        }

        return $generatedRules;
    }

    /**
     * Generate a unique cache key for the current request.
     */
    protected function getCacheKey(): string
    {
        $modelName = is_string($this->model) ? $this->model : get_class($this->model);
        return 'auto-validator:' . md5($modelName . $this->context . $this->id . $this->profile);
    }
}
