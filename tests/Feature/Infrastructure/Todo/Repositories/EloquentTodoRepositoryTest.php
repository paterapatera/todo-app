<?php

use App\Domain\Todo\Entities\Todo;
use App\Domain\Todo\Repositories\TodoRepository;
use App\Domain\Todo\ValueObjects\CreatedAt;
use App\Domain\Todo\ValueObjects\TodoCompleted;
use App\Domain\Todo\ValueObjects\TodoId;
use App\Domain\Todo\ValueObjects\TodoTitle;
use App\Domain\Todo\ValueObjects\UpdatedAt;
use Carbon\Carbon;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

test('Todoエンティティを保存できる', function () {
    $repository = app(TodoRepository::class);

    $id = TodoId::fromString('V1StGXR8_Z5jdHi6B-myT');
    $title = TodoTitle::fromString('My Todo Title');
    $completed = TodoCompleted::fromBool(false);
    $createdAt = CreatedAt::fromCarbon(Carbon::parse('2024-01-01 12:00:00'));
    $updatedAt = UpdatedAt::fromCarbon(Carbon::parse('2024-01-01 12:00:00'));

    $todo = new Todo(
        id: $id,
        title: $title,
        completed: $completed,
        createdAt: $createdAt,
        updatedAt: $updatedAt
    );

    $saved = $repository->save($todo);

    expect($saved->id->value)->toBe('V1StGXR8_Z5jdHi6B-myT');
    expect($saved->title->value)->toBe('My Todo Title');
    expect($saved->completed->value)->toBeFalse();
    expect($saved->createdAt->value->toDateTimeString())->toBe('2024-01-01 12:00:00');
});

test('保存したTodoエンティティがデータベースに保存される', function () {
    $repository = app(TodoRepository::class);

    $id = TodoId::fromString('V1StGXR8_Z5jdHi6B-myT');
    $title = TodoTitle::fromString('My Todo Title');
    $completed = TodoCompleted::fromBool(false);
    $createdAt = CreatedAt::fromCarbon(Carbon::parse('2024-01-01 12:00:00'));
    $updatedAt = UpdatedAt::fromCarbon(Carbon::parse('2024-01-01 12:00:00'));

    $todo = new Todo(
        id: $id,
        title: $title,
        completed: $completed,
        createdAt: $createdAt,
        updatedAt: $updatedAt
    );

    $repository->save($todo);

    $this->assertDatabaseHas('todos', [
        'id' => 'V1StGXR8_Z5jdHi6B-myT',
        'title' => 'My Todo Title',
        'completed' => false,
    ]);
});

test('IDでTodoエンティティを取得できる', function () {
    $repository = app(TodoRepository::class);

    $id = TodoId::fromString('V1StGXR8_Z5jdHi6B-myT');
    $title = TodoTitle::fromString('My Todo Title');
    $completed = TodoCompleted::fromBool(false);
    $createdAt = CreatedAt::fromCarbon(Carbon::parse('2024-01-01 12:00:00'));
    $updatedAt = UpdatedAt::fromCarbon(Carbon::parse('2024-01-01 12:00:00'));

    $todo = new Todo(
        id: $id,
        title: $title,
        completed: $completed,
        createdAt: $createdAt,
        updatedAt: $updatedAt
    );

    $repository->save($todo);

    $found = $repository->findById($id);

    expect($found)->not->toBeNull();
    expect($found->id->value)->toBe('V1StGXR8_Z5jdHi6B-myT');
    expect($found->title->value)->toBe('My Todo Title');
    expect($found->completed->value)->toBeFalse();
});

test('存在しないIDでTodoエンティティを取得しようとするとnullが返る', function () {
    $repository = app(TodoRepository::class);

    $id = TodoId::fromString('V1StGXR8_Z5jdHi6B-myT');

    $found = $repository->findById($id);

    expect($found)->toBeNull();
});

test('保存時にupdated_atが自動的に更新される', function () {
    $repository = app(TodoRepository::class);

    $id = TodoId::fromString('V1StGXR8_Z5jdHi6B-myT');
    $title = TodoTitle::fromString('My Todo Title');
    $completed = TodoCompleted::fromBool(false);
    $createdAt = CreatedAt::fromCarbon(Carbon::parse('2024-01-01 12:00:00'));
    $updatedAt = UpdatedAt::fromCarbon(Carbon::parse('2024-01-01 12:00:00'));

    $todo = new Todo(
        id: $id,
        title: $title,
        completed: $completed,
        createdAt: $createdAt,
        updatedAt: $updatedAt
    );

    $saved = $repository->save($todo);

    // updated_atが現在時刻に近いことを確認（保存時に自動更新される）
    expect($saved->updatedAt->value->timestamp)
        ->toBeGreaterThanOrEqual(Carbon::now()->subSecond()->timestamp);
});
