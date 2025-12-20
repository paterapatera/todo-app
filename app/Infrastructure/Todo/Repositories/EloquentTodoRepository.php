<?php

declare(strict_types=1);

namespace App\Infrastructure\Todo\Repositories;

use App\Domain\Todo\Entities\Todo;
use App\Domain\Todo\Repositories\TodoRepository;
use App\Domain\Todo\ValueObjects\CreatedAt;
use App\Domain\Todo\ValueObjects\TodoCompleted;
use App\Domain\Todo\ValueObjects\TodoId;
use App\Domain\Todo\ValueObjects\TodoTitle;
use App\Domain\Todo\ValueObjects\UpdatedAt;
use App\Models\Todo as TodoModel;

class EloquentTodoRepository implements TodoRepository
{
    public function __construct(
        private TodoModel $model
    ) {}

    public function save(Todo $todo): Todo
    {
        $model = $this->model->newQuery()->find($todo->id->value);

        $isNew = $model === null;

        if ($isNew) {
            $model = $this->model->newInstance();
            $model->id = $todo->id->value;
            $model->created_at = $todo->createdAt->value;
        }

        $model->title = $todo->title->value;
        $model->completed = $todo->completed->value;

        $model->save();

        // 保存後にEloquentモデルから取得（updated_atが自動更新される）
        $model->refresh();

        return $this->toEntity($model);
    }

    public function findById(TodoId $id): ?Todo
    {
        $model = $this->model->newQuery()->find($id->value);

        if ($model === null) {
            return null;
        }

        return $this->toEntity($model);
    }

    private function toEntity(TodoModel $model): Todo
    {
        assert($model->id !== null, 'Todo ID must not be null');
        assert($model->created_at !== null, 'Todo created_at must not be null');
        assert($model->updated_at !== null, 'Todo updated_at must not be null');

        /** @var string $id */
        $id = $model->id;

        return new Todo(
            id: TodoId::fromString($id),
            title: TodoTitle::fromString($model->title),
            completed: TodoCompleted::fromBool($model->completed),
            createdAt: CreatedAt::fromCarbon($model->created_at),
            updatedAt: UpdatedAt::fromCarbon($model->updated_at)
        );
    }
}
