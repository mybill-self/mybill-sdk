<?php

namespace App\Modules;

final class ModuleResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $message = '',
        public readonly array $data = [],
        public readonly bool $uncertain = false,
    ) {}

    public static function ok(string $message = 'Success', array $data = []): self
    {
        return new self(true, $message, $data);
    }

    public static function fail(string $message, array $data = [], bool $uncertain = false): self
    {
        return new self(false, $message, $data, $uncertain);
    }

    public static function unsupported(string $operation): self
    {
        return new self(false, "This module does not support: {$operation}");
    }
}
