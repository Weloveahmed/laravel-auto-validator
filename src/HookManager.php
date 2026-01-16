<?php

namespace Weloveahmed\AutoValidator;

use Weloveahmed\AutoValidator\Contracts\Hook;

class HookManager
{
    protected array $hooks = [];

    /**
     * Register a hook handler.
     */
    public function register(string $name, Hook $handler): void
    {
        $this->hooks[$name][] = $handler;
    }

    /**
     * Dispatch a hook and return the processed payload.
     */
    public function dispatch(string $name, mixed $payload): mixed
    {
        if (!isset($this->hooks[$name])) {
            return $payload;
        }

        foreach ($this->hooks[$name] as $handler) {
            $payload = $handler->handle($payload);
        }

        return $payload;
    }
}
