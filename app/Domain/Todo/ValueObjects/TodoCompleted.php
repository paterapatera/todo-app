<?php

declare(strict_types=1);

namespace App\Domain\Todo\ValueObjects;

final readonly class TodoCompleted
{
    public function __construct(
        public readonly bool $value
    ) {}

    public static function fromBool(bool $value): self
    {
        return new self($value);
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value ? '1' : '';
    }
}
