<?php

use App\Domain\Todo\ValueObjects\TodoId;

test('有効なnanoid文字列からTodoIdを作成できる', function () {
    $nanoid = 'V1StGXR8_Z5jdHi6B-myT';
    $todoId = TodoId::fromString($nanoid);

    expect($todoId->value)->toBe($nanoid);
});

test('空文字列からTodoIdを作成しようとすると例外が発生する', function () {
    expect(fn () => TodoId::fromString(''))
        ->toThrow(InvalidArgumentException::class);
});

test('同じ値を持つ2つのTodoIdインスタンスは等しい', function () {
    $nanoid = 'V1StGXR8_Z5jdHi6B-myT';
    $todoId1 = TodoId::fromString($nanoid);
    $todoId2 = TodoId::fromString($nanoid);

    expect($todoId1)->toEqual($todoId2);
    expect($todoId1->equals($todoId2))->toBeTrue();
});

test('異なる値を持つ2つのTodoIdインスタンスは等しくない', function () {
    $todoId1 = TodoId::fromString('V1StGXR8_Z5jdHi6B-myT');
    $todoId2 = TodoId::fromString('V1StGXR8_Z5jdHi6B-mzT');

    expect($todoId1)->not->toEqual($todoId2);
    expect($todoId1->equals($todoId2))->toBeFalse();
});

test('TodoIdは文字列に変換できる', function () {
    $nanoid = 'V1StGXR8_Z5jdHi6B-myT';
    $todoId = TodoId::fromString($nanoid);

    expect((string) $todoId)->toBe($nanoid);
});
