<?php

use App\Domain\Todo\ValueObjects\TodoTitle;

test('有効な文字列からTodoTitleを作成できる', function () {
    $title = 'My Todo Title';
    $todoTitle = TodoTitle::fromString($title);

    expect($todoTitle->value)->toBe($title);
});

test('空文字列からTodoTitleを作成しようとすると例外が発生する', function () {
    expect(fn () => TodoTitle::fromString(''))
        ->toThrow(InvalidArgumentException::class);
});

test('空白のみの文字列からTodoTitleを作成しようとすると例外が発生する', function () {
    expect(fn () => TodoTitle::fromString('   '))
        ->toThrow(InvalidArgumentException::class);
});

test('255文字を超える文字列からTodoTitleを作成しようとすると例外が発生する', function () {
    $longTitle = str_repeat('a', 256);
    expect(fn () => TodoTitle::fromString($longTitle))
        ->toThrow(InvalidArgumentException::class);
});

test('ちょうど255文字の文字列からTodoTitleを作成できる', function () {
    $title = str_repeat('a', 255);
    $todoTitle = TodoTitle::fromString($title);

    expect($todoTitle->value)->toBe($title);
});

test('同じ値を持つ2つのTodoTitleインスタンスは等しい', function () {
    $title = 'My Todo Title';
    $todoTitle1 = TodoTitle::fromString($title);
    $todoTitle2 = TodoTitle::fromString($title);

    expect($todoTitle1)->toEqual($todoTitle2);
    expect($todoTitle1->equals($todoTitle2))->toBeTrue();
});

test('異なる値を持つ2つのTodoTitleインスタンスは等しくない', function () {
    $todoTitle1 = TodoTitle::fromString('My Todo Title');
    $todoTitle2 = TodoTitle::fromString('Another Todo Title');

    expect($todoTitle1)->not->toEqual($todoTitle2);
    expect($todoTitle1->equals($todoTitle2))->toBeFalse();
});

test('TodoTitleは文字列に変換できる', function () {
    $title = 'My Todo Title';
    $todoTitle = TodoTitle::fromString($title);

    expect((string) $todoTitle)->toBe($title);
});
