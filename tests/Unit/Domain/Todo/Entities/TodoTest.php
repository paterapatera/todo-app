<?php

use App\Domain\Todo\Entities\Todo;
use App\Domain\Todo\ValueObjects\CreatedAt;
use App\Domain\Todo\ValueObjects\TodoCompleted;
use App\Domain\Todo\ValueObjects\TodoId;
use App\Domain\Todo\ValueObjects\TodoTitle;
use App\Domain\Todo\ValueObjects\UpdatedAt;
use Carbon\Carbon;

test('バリューオブジェクトからTodoエンティティを作成できる', function () {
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

    expect($todo->id)->toEqual($id);
    expect($todo->title)->toEqual($title);
    expect($todo->completed)->toEqual($completed);
    expect($todo->createdAt)->toEqual($createdAt);
    expect($todo->updatedAt)->toEqual($updatedAt);
});

test('Todoエンティティの各属性にアクセスできる', function () {
    $id = TodoId::fromString('V1StGXR8_Z5jdHi6B-myT');
    $title = TodoTitle::fromString('My Todo Title');
    $completed = TodoCompleted::fromBool(true);
    $createdAt = CreatedAt::fromCarbon(Carbon::parse('2024-01-01 12:00:00'));
    $updatedAt = UpdatedAt::fromCarbon(Carbon::parse('2024-01-01 13:00:00'));

    $todo = new Todo(
        id: $id,
        title: $title,
        completed: $completed,
        createdAt: $createdAt,
        updatedAt: $updatedAt
    );

    expect($todo->id->value)->toBe('V1StGXR8_Z5jdHi6B-myT');
    expect($todo->title->value)->toBe('My Todo Title');
    expect($todo->completed->value)->toBeTrue();
    expect($todo->createdAt->value->toDateTimeString())->toBe('2024-01-01 12:00:00');
    expect($todo->updatedAt->value->toDateTimeString())->toBe('2024-01-01 13:00:00');
});

test('同じ属性を持つ2つのTodoエンティティは等しい', function () {
    $id = TodoId::fromString('V1StGXR8_Z5jdHi6B-myT');
    $title = TodoTitle::fromString('My Todo Title');
    $completed = TodoCompleted::fromBool(false);
    $createdAt = CreatedAt::fromCarbon(Carbon::parse('2024-01-01 12:00:00'));
    $updatedAt = UpdatedAt::fromCarbon(Carbon::parse('2024-01-01 12:00:00'));

    $todo1 = new Todo(
        id: $id,
        title: $title,
        completed: $completed,
        createdAt: $createdAt,
        updatedAt: $updatedAt
    );

    $todo2 = new Todo(
        id: $id,
        title: $title,
        completed: $completed,
        createdAt: $createdAt,
        updatedAt: $updatedAt
    );

    expect($todo1)->toEqual($todo2);
    expect($todo1->equals($todo2))->toBeTrue();
});

test('異なる属性を持つ2つのTodoエンティティは等しくない', function () {
    $id1 = TodoId::fromString('V1StGXR8_Z5jdHi6B-myT');
    $id2 = TodoId::fromString('V1StGXR8_Z5jdHi6B-mzT');
    $title = TodoTitle::fromString('My Todo Title');
    $completed = TodoCompleted::fromBool(false);
    $createdAt = CreatedAt::fromCarbon(Carbon::parse('2024-01-01 12:00:00'));
    $updatedAt = UpdatedAt::fromCarbon(Carbon::parse('2024-01-01 12:00:00'));

    $todo1 = new Todo(
        id: $id1,
        title: $title,
        completed: $completed,
        createdAt: $createdAt,
        updatedAt: $updatedAt
    );

    $todo2 = new Todo(
        id: $id2,
        title: $title,
        completed: $completed,
        createdAt: $createdAt,
        updatedAt: $updatedAt
    );

    expect($todo1)->not->toEqual($todo2);
    expect($todo1->equals($todo2))->toBeFalse();
});
