<?php

declare(strict_types=1);

namespace App\Domain\Todo\ValueObjects;

final readonly class TodoId
{
    public function __construct(
        public readonly string $value
    ) {
        if (trim($value) === '') {
            throw new \InvalidArgumentException('TodoId cannot be empty.');
        }
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
