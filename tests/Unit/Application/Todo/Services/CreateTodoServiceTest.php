<?php

use App\Application\Todo\Services\CreateTodoService;
use App\Domain\Todo\Entities\Todo;
use App\Domain\Todo\Repositories\TodoRepository;
use App\Domain\Todo\ValueObjects\CreatedAt;
use App\Domain\Todo\ValueObjects\TodoCompleted;
use App\Domain\Todo\ValueObjects\TodoId;
use App\Domain\Todo\ValueObjects\TodoTitle;
use App\Domain\Todo\ValueObjects\UpdatedAt;
use Hidehalo\Nanoid\Client;

use function Pest\Laravel\mock;

test('タイトルからTodoエンティティを作成できる', function () {
    $nanoidClient = mock(Client::class);
    $nanoidClient->shouldReceive('generateId')
        ->once()
        ->andReturn('V1StGXR8_Z5jdHi6B-myT');

    $repository = mock(TodoRepository::class);
    $repository->shouldReceive('save')
        ->once()
        ->andReturnUsing(function (Todo $todo) {
            return $todo;
        });

    $service = new CreateTodoService($repository, $nanoidClient);

    $result = $service->create(['title' => 'My Todo Title']);

    expect($result)->toBeInstanceOf(Todo::class);
    expect($result->id->value)->toBe('V1StGXR8_Z5jdHi6B-myT');
    expect($result->title->value)->toBe('My Todo Title');
    expect($result->completed->value)->toBeFalse();
});

test('nanoidを生成してTodoIdバリューオブジェクトを作成する', function () {
    $nanoidClient = mock(Client::class);
    $nanoidClient->shouldReceive('generateId')
        ->once()
        ->andReturn('V1StGXR8_Z5jdHi6B-myT');

    $repository = mock(TodoRepository::class);
    $repository->shouldReceive('save')
        ->once()
        ->andReturnUsing(function (Todo $todo) {
            return $todo;
        });

    $service = new CreateTodoService($repository, $nanoidClient);

    $result = $service->create(['title' => 'My Todo Title']);

    expect($result->id->value)->toBe('V1StGXR8_Z5jdHi6B-myT');
});

test('TodoCompletedのデフォルト値はfalseである', function () {
    $nanoidClient = mock(Client::class);
    $nanoidClient->shouldReceive('generateId')
        ->once()
        ->andReturn('V1StGXR8_Z5jdHi6B-myT');

    $repository = mock(TodoRepository::class);
    $repository->shouldReceive('save')
        ->once()
        ->andReturnUsing(function (Todo $todo) {
            return $todo;
        });

    $service = new CreateTodoService($repository, $nanoidClient);

    $result = $service->create(['title' => 'My Todo Title']);

    expect($result->completed->value)->toBeFalse();
});

test('CreatedAtとUpdatedAtが現在日時に設定される', function () {
    $nanoidClient = mock(Client::class);
    $nanoidClient->shouldReceive('generateId')
        ->once()
        ->andReturn('V1StGXR8_Z5jdHi6B-myT');

    $repository = mock(TodoRepository::class);
    $repository->shouldReceive('save')
        ->once()
        ->andReturnUsing(function (Todo $todo) {
            return $todo;
        });

    $service = new CreateTodoService($repository, $nanoidClient);

    $before = \Carbon\Carbon::now();
    $result = $service->create(['title' => 'My Todo Title']);
    $after = \Carbon\Carbon::now();

    expect($result->createdAt->value->timestamp)
        ->toBeGreaterThanOrEqual($before->timestamp)
        ->toBeLessThanOrEqual($after->timestamp);
    expect($result->updatedAt->value->timestamp)
        ->toBeGreaterThanOrEqual($before->timestamp)
        ->toBeLessThanOrEqual($after->timestamp);
});

test('リポジトリを通じてTodoエンティティを永続化する', function () {
    $nanoidClient = mock(Client::class);
    $nanoidClient->shouldReceive('generateId')
        ->once()
        ->andReturn('V1StGXR8_Z5jdHi6B-myT');

    $savedTodo = new Todo(
        id: TodoId::fromString('V1StGXR8_Z5jdHi6B-myT'),
        title: TodoTitle::fromString('My Todo Title'),
        completed: TodoCompleted::fromBool(false),
        createdAt: CreatedAt::now(),
        updatedAt: UpdatedAt::now()
    );

    $repository = mock(TodoRepository::class);
    $repository->shouldReceive('save')
        ->once()
        ->with(\Mockery::on(function (Todo $todo) {
            return $todo->id->value === 'V1StGXR8_Z5jdHi6B-myT'
                && $todo->title->value === 'My Todo Title'
                && $todo->completed->value === false;
        }))
        ->andReturn($savedTodo);

    $service = new CreateTodoService($repository, $nanoidClient);

    $result = $service->create(['title' => 'My Todo Title']);

    expect($result)->toBe($savedTodo);
});
