<?php

namespace Weloveahmed\AutoValidator\Contracts;

interface Hook
{
    /**
     * Handle the hook.
     */
    public function handle(mixed $payload): mixed;
}
