<?php

declare(strict_types=1);

namespace App\Core;

abstract class Request
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function string(string $key): string
    {
        $value = $this->data[$key] ?? '';
        return trim((string)$value);
    }

    public function int(string $key): int
    {
        return (int)($this->data[$key] ?? 0);
    }

    /** @return string[] */
    abstract public function validate(): array;
}
