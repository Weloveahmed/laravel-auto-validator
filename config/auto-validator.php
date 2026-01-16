<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Caching Strategy
    |--------------------------------------------------------------------------
    |
    | Define whether validation rules should be cached to improve performance.
    |
    */
    'cache' => [
        'enabled' => env('AUTO_VALIDATOR_CACHE', false),
        'driver'  => env('AUTO_VALIDATOR_CACHE_DRIVER', 'file'),
        'ttl'     => env('AUTO_VALIDATOR_CACHE_TTL', 3600),
    ],

    /*
    |--------------------------------------------------------------------------
    | Ignored Columns
    |--------------------------------------------------------------------------
    |
    | These columns will be ignored by default when generating rules.
    |
    */
    'ignore_columns' => [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Overrides Path
    |--------------------------------------------------------------------------
    |
    | Path where custom model validation overrides are stored.
    |
    */
    'overrides_path' => app_path('AutoValidation'),
];
