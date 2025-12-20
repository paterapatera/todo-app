<?php

declare(strict_types=1);

namespace App\Application\Todo\Services;

use App\Domain\Todo\Entities\Todo;
use App\Domain\Todo\Repositories\TodoRepository;
use App\Domain\Todo\ValueObjects\CreatedAt;
use App\Domain\Todo\ValueObjects\TodoCompleted;
use App\Domain\Todo\ValueObjects\TodoId;
use App\Domain\Todo\ValueObjects\TodoTitle;
use App\Domain\Todo\ValueObjects\UpdatedAt;
use Hidehalo\Nanoid\Client;

class CreateTodoService
{
    public function __construct(
        private TodoRepository $repository,
        private Client $nanoidClient
    ) {}

    /**
     * Todoエンティティを作成し、リポジトリを通じて永続化する。
     *
     * @param  array{title: string}  $data
     */
    public function create(array $data): Todo
    {
        // ドメインエンティティを生成
        $todo = new Todo(
            id: TodoId::fromString($this->nanoidClient->generateId()),
            title: TodoTitle::fromString($data['title']),
            completed: TodoCompleted::fromBool(false),
            createdAt: CreatedAt::now(),
            updatedAt: UpdatedAt::now()
        );

        // リポジトリを通じて永続化
        return $this->repository->save($todo);
    }
}
