<?php

use App\Presentation\Todo\StoreTodoRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Factory;
use Tests\TestCase;

uses(TestCase::class);

test('StoreTodoRequestはFormRequestを継承している', function () {
    $request = new StoreTodoRequest;

    expect($request)->toBeInstanceOf(FormRequest::class);
});

test('authorize()はtrueを返す（認証不要）', function () {
    $request = new StoreTodoRequest;

    expect($request->authorize())->toBeTrue();
});

test('rules()はtitleのバリデーションルールを返す', function () {
    $request = new StoreTodoRequest;
    $rules = $request->rules();

    expect($rules)->toBeArray();
    expect($rules)->toHaveKey('title');
    expect($rules['title'])->toBeArray();
    expect($rules['title'])->toContain('required');
    expect($rules['title'])->toContain('string');
    expect($rules['title'])->toContain('max:255');
});

test('有効なtitleでバリデーションが通る', function () {
    $request = new StoreTodoRequest;
    $rules = $request->rules();

    $validator = app(Factory::class)->make(
        ['title' => 'My Todo Title'],
        $rules
    );

    expect($validator->passes())->toBeTrue();
});

test('titleが必須である', function () {
    $request = new StoreTodoRequest;
    $rules = $request->rules();

    $validator = app(Factory::class)->make(
        [],
        $rules
    );

    expect($validator->fails())->toBeTrue();
    expect($validator->errors()->has('title'))->toBeTrue();
    expect($validator->errors()->first('title'))->toContain('required');
});

test('titleが文字列である', function () {
    $request = new StoreTodoRequest;
    $rules = $request->rules();

    $validator = app(Factory::class)->make(
        ['title' => 123],
        $rules
    );

    expect($validator->fails())->toBeTrue();
    expect($validator->errors()->has('title'))->toBeTrue();
    expect($validator->errors()->first('title'))->toContain('string');
});

test('titleが255文字以下である', function () {
    $request = new StoreTodoRequest;
    $rules = $request->rules();

    $validator = app(Factory::class)->make(
        ['title' => str_repeat('a', 256)],
        $rules
    );

    expect($validator->fails())->toBeTrue();
    expect($validator->errors()->has('title'))->toBeTrue();
    expect($validator->errors()->first('title'))->toContain('255');
});

test('titleが255文字ちょうどでバリデーションが通る', function () {
    $request = new StoreTodoRequest;
    $rules = $request->rules();

    $validator = app(Factory::class)->make(
        ['title' => str_repeat('a', 255)],
        $rules
    );

    expect($validator->passes())->toBeTrue();
});
