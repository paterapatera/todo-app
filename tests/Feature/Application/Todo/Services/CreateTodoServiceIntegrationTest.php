<?php

use App\Application\Todo\Services\CreateTodoService;
use App\Domain\Todo\Repositories\TodoRepository;
use Hidehalo\Nanoid\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('CreateTodoServiceとTodoRepositoryが正しく連携してTodoを作成できる', function () {
    $nanoidClient = new Client;
    $repository = app(TodoRepository::class);
    $service = new CreateTodoService($repository, $nanoidClient);

    $todo = $service->create(['title' => '統合テストTodo']);

    expect($todo)->not->toBeNull();
    expect($todo->title->value)->toBe('統合テストTodo');
    expect($todo->completed->value)->toBeFalse();
    expect($todo->id->value)->not->toBeEmpty();
    expect($todo->createdAt->value)->toBeInstanceOf(\Carbon\Carbon::class);
    expect($todo->updatedAt->value)->toBeInstanceOf(\Carbon\Carbon::class);
});

test('CreateTodoServiceとTodoRepositoryが正しく連携してデータベースに保存する', function () {
    $nanoidClient = new Client;
    $repository = app(TodoRepository::class);
    $service = new CreateTodoService($repository, $nanoidClient);

    $todo = $service->create(['title' => 'DB保存テストTodo']);

    // データベースに保存されていることを確認
    $this->assertDatabaseHas('todos', [
        'id' => $todo->id->value,
        'title' => 'DB保存テストTodo',
        'completed' => false,
    ]);

    // リポジトリから取得できることを確認
    $found = $repository->findById($todo->id);
    expect($found)->not->toBeNull();
    expect($found->title->value)->toBe('DB保存テストTodo');
    expect($found->completed->value)->toBeFalse();
});

test('CreateTodoServiceで作成したTodoはリポジトリから取得できる', function () {
    $nanoidClient = new Client;
    $repository = app(TodoRepository::class);
    $service = new CreateTodoService($repository, $nanoidClient);

    $createdTodo = $service->create(['title' => '取得テストTodo']);

    // リポジトリから取得
    $foundTodo = $repository->findById($createdTodo->id);

    expect($foundTodo)->not->toBeNull();
    expect($foundTodo->id->value)->toBe($createdTodo->id->value);
    expect($foundTodo->title->value)->toBe($createdTodo->title->value);
    expect($foundTodo->completed->value)->toBe($createdTodo->completed->value);
});

test('CreateTodoServiceで複数のTodoを作成できる', function () {
    $nanoidClient = new Client;
    $repository = app(TodoRepository::class);
    $service = new CreateTodoService($repository, $nanoidClient);

    $todo1 = $service->create(['title' => 'Todo 1']);
    $todo2 = $service->create(['title' => 'Todo 2']);

    expect($todo1->id->value)->not->toBe($todo2->id->value);
    expect($todo1->title->value)->toBe('Todo 1');
    expect($todo2->title->value)->toBe('Todo 2');

    // 両方ともデータベースに保存されていることを確認
    $this->assertDatabaseHas('todos', [
        'id' => $todo1->id->value,
        'title' => 'Todo 1',
    ]);
    $this->assertDatabaseHas('todos', [
        'id' => $todo2->id->value,
        'title' => 'Todo 2',
    ]);
});
