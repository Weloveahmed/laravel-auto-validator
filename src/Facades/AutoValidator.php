<?php

namespace Weloveahmed\AutoValidator\Facades;

use Illuminate\Support\Facades\Facade;

class AutoValidator extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'auto-validator';
    }
}
