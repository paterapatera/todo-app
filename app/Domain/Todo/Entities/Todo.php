<?php

declare(strict_types=1);

namespace App\Domain\Todo\Entities;

use App\Domain\Todo\ValueObjects\CreatedAt;
use App\Domain\Todo\ValueObjects\TodoCompleted;
use App\Domain\Todo\ValueObjects\TodoId;
use App\Domain\Todo\ValueObjects\TodoTitle;
use App\Domain\Todo\ValueObjects\UpdatedAt;

final readonly class Todo
{
    public function __construct(
        public readonly TodoId $id,
        public readonly TodoTitle $title,
        public readonly TodoCompleted $completed,
        public readonly CreatedAt $createdAt,
        public readonly UpdatedAt $updatedAt
    ) {}

    public function equals(self $other): bool
    {
        return $this->id->equals($other->id)
            && $this->title->equals($other->title)
            && $this->completed->equals($other->completed)
            && $this->createdAt->equals($other->createdAt)
            && $this->updatedAt->equals($other->updatedAt);
    }
}
