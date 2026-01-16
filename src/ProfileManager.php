<?php

namespace Weloveahmed\AutoValidator;

use Illuminate\Database\Eloquent\Model;

class ProfileManager
{
    /**
     * Get rules from a specific profile.
     */
    public function getProfileRules(string $profileName, string|Model $model): array
    {
        $modelClass = is_string($model) ? $model : get_class($model);
        $shortName  = (new \ReflectionClass($modelClass))->getShortName();

        // Try to load from app/AutoValidation/Profiles/{ProfileName}/{ModelName}.php
        $profilePath = config('auto-validator.profiles_path', app_path('AutoValidation/Profiles'));
        $file = "{$profilePath}/{$profileName}/{$shortName}.php";

        if (file_exists($file)) {
            $rules = include $file;
            return is_array($rules) ? $rules : [];
        }

        // Fallback: check config for global profile rules
        return config("auto-validator.profiles.{$profileName}.{$shortName}", []);
    }
}
