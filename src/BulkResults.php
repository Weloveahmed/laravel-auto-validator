<?php

namespace Weloveahmed\AutoValidator;

class BulkResults
{
    protected array $valid = [];
    protected array $errors = [];

    public function addValid(int $index, array $data): void
    {
        $this->valid[$index] = $data;
    }

    public function addError(int $index, array $errors): void
    {
        $this->errors[$index] = $errors;
    }

    public function validated(): array
    {
        return $this->valid;
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function fails(): bool
    {
        return count($this->errors) > 0;
    }
}
