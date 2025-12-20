<?php

declare(strict_types=1);

namespace App\Domain\Todo\ValueObjects;

final readonly class TodoTitle
{
    private const int MAX_LENGTH = 255;

    public function __construct(
        public readonly string $value
    ) {
        $trimmed = trim($value);
        if ($trimmed === '') {
            throw new \InvalidArgumentException('TodoTitle cannot be empty.');
        }

        if (mb_strlen($trimmed) > self::MAX_LENGTH) {
            throw new \InvalidArgumentException(
                sprintf('TodoTitle cannot exceed %d characters.', self::MAX_LENGTH)
            );
        }
    }

    public static function fromString(string $value): self
    {
        return new self(trim($value));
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
