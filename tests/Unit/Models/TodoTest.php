<?php

use App\Models\Todo;

test('Todoモデルの主キーは文字列型である', function () {
    $todo = new Todo;

    expect($todo->getKeyType())->toBe('string');
});

test('Todoモデルの主キーは自動インクリメントしない', function () {
    $todo = new Todo;

    expect($todo->getIncrementing())->toBeFalse();
});

test('Todoモデルのfillable属性が正しく設定されている', function () {
    $todo = new Todo;

    expect($todo->getFillable())->toBe(['id', 'title', 'completed']);
});

test('Todoモデルのcompleted属性のデフォルト値はfalseである', function () {
    $todo = new Todo;

    expect($todo->completed)->toBeFalse();
});

test('Todoモデルに属性を設定できる', function () {
    $todo = new Todo;
    $todo->id = 'V1StGXR8_Z5jdHi6B-myT';
    $todo->title = 'My Todo Title';
    $todo->completed = true;

    expect($todo->id)->toBe('V1StGXR8_Z5jdHi6B-myT');
    expect($todo->title)->toBe('My Todo Title');
    expect($todo->completed)->toBeTrue();
});
