<?php

use App\Domain\Todo\ValueObjects\TodoCompleted;

test('trueからTodoCompletedを作成できる', function () {
    $todoCompleted = TodoCompleted::fromBool(true);

    expect($todoCompleted->value)->toBeTrue();
});

test('falseからTodoCompletedを作成できる', function () {
    $todoCompleted = TodoCompleted::fromBool(false);

    expect($todoCompleted->value)->toBeFalse();
});

test('同じ値を持つ2つのTodoCompletedインスタンスは等しい', function () {
    $todoCompleted1 = TodoCompleted::fromBool(true);
    $todoCompleted2 = TodoCompleted::fromBool(true);

    expect($todoCompleted1)->toEqual($todoCompleted2);
    expect($todoCompleted1->equals($todoCompleted2))->toBeTrue();
});

test('異なる値を持つ2つのTodoCompletedインスタンスは等しくない', function () {
    $todoCompleted1 = TodoCompleted::fromBool(true);
    $todoCompleted2 = TodoCompleted::fromBool(false);

    expect($todoCompleted1)->not->toEqual($todoCompleted2);
    expect($todoCompleted1->equals($todoCompleted2))->toBeFalse();
});

test('TodoCompletedは文字列に変換できる', function () {
    $todoCompleted = TodoCompleted::fromBool(true);

    expect((string) $todoCompleted)->toBe('1');
});

test('falseのTodoCompletedは文字列に変換すると空文字列になる', function () {
    $todoCompleted = TodoCompleted::fromBool(false);

    expect((string) $todoCompleted)->toBe('');
});
