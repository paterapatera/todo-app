<?php

declare(strict_types=1);

namespace App\Domain\Todo\Repositories;

use App\Domain\Todo\Entities\Todo;
use App\Domain\Todo\ValueObjects\TodoId;

interface TodoRepository
{
    /**
     * Todoエンティティを保存する。
     */
    public function save(Todo $todo): Todo;

    /**
     * IDでTodoエンティティを取得する。
     */
    public function findById(TodoId $id): ?Todo;
}
