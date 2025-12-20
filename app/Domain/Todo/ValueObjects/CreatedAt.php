<?php

declare(strict_types=1);

namespace App\Domain\Todo\ValueObjects;

use Carbon\Carbon;

final readonly class CreatedAt
{
    public function __construct(
        public readonly Carbon $value
    ) {}

    public static function fromCarbon(Carbon $value): self
    {
        return new self($value->copy());
    }

    public static function now(): self
    {
        return new self(Carbon::now());
    }

    public function equals(self $other): bool
    {
        return $this->value->equalTo($other->value);
    }

    public function __toString(): string
    {
        return $this->value->toIso8601String();
    }
}
