<?php

namespace App\Domain\Employee;

class Phone
{
    private string $value;

    public function __construct(string $value)
    {
        if (! preg_match('/^\+?[0-9]{7,15}$/', $value)) {
            throw new \InvalidArgumentException("Invalid phone: {$value}");
        }
        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }
}
