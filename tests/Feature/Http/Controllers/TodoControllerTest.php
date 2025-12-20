<?php

use App\Application\Todo\Services\CreateTodoService;
use App\Domain\Todo\Repositories\TodoRepository;
use Hidehalo\Nanoid\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\mock;

uses(RefreshDatabase::class);

test('store()メソッドでTodoを作成できる', function () {
    $nanoidClient = mock(Client::class);
    $nanoidClient->shouldReceive('generateId')
        ->once()
        ->andReturn('V1StGXR8_Z5jdHi6B-myT');

    $repository = app(TodoRepository::class);
    $service = new CreateTodoService($repository, $nanoidClient);

    app()->instance(CreateTodoService::class, $service);

    $response = $this->post('/todos', [
        'title' => 'My Todo Title',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    $this->assertDatabaseHas('todos', [
        'id' => 'V1StGXR8_Z5jdHi6B-myT',
        'title' => 'My Todo Title',
        'completed' => false,
    ]);
});

test('store()メソッドでバリデーションエラーが発生する', function () {
    $response = $this->post('/todos', []);

    $response->assertSessionHasErrors('title');
});

test('store()メソッドでtitleが空文字列の場合バリデーションエラーが発生する', function () {
    $response = $this->post('/todos', [
        'title' => '',
    ]);

    $response->assertSessionHasErrors('title');
});

test('store()メソッドでtitleが256文字以上の場合バリデーションエラーが発生する', function () {
    $response = $this->post('/todos', [
        'title' => str_repeat('a', 256),
    ]);

    $response->assertSessionHasErrors('title');
});

test('store()メソッドで成功時はback()でリダイレクトする', function () {
    $nanoidClient = mock(Client::class);
    $nanoidClient->shouldReceive('generateId')
        ->once()
        ->andReturn('V1StGXR8_Z5jdHi6B-myT');

    $repository = app(TodoRepository::class);
    $service = new CreateTodoService($repository, $nanoidClient);

    app()->instance(CreateTodoService::class, $service);

    $response = $this->from('/dashboard')->post('/todos', [
        'title' => 'My Todo Title',
    ]);

    $response->assertRedirect('/dashboard');
});

test('store()メソッドで実際のnanoidクライアントを使用してTodoを作成できる', function () {
    // モックを使わず、実際のnanoidクライアントを使用
    $nanoidClient = new Client;
    $repository = app(TodoRepository::class);
    $service = new CreateTodoService($repository, $nanoidClient);

    app()->instance(CreateTodoService::class, $service);

    $response = $this->post('/todos', [
        'title' => '実際のnanoidテストTodo',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    // データベースに保存されていることを確認（IDは動的に生成される）
    $this->assertDatabaseHas('todos', [
        'title' => '実際のnanoidテストTodo',
        'completed' => false,
    ]);

    // 保存されたTodoのIDがnanoid形式であることを確認
    $todo = \App\Models\Todo::where('title', '実際のnanoidテストTodo')->first();
    expect($todo)->not->toBeNull();
    expect($todo->id)->not->toBeEmpty();
    expect(strlen($todo->id))->toBeGreaterThan(10); // nanoidは通常21文字
});

test('store()メソッドでタイトルが255文字ちょうどの場合にバリデーションが通る', function () {
    $nanoidClient = mock(Client::class);
    $nanoidClient->shouldReceive('generateId')
        ->once()
        ->andReturn('V1StGXR8_Z5jdHi6B-myT');

    $repository = app(TodoRepository::class);
    $service = new CreateTodoService($repository, $nanoidClient);

    app()->instance(CreateTodoService::class, $service);

    $response = $this->post('/todos', [
        'title' => str_repeat('a', 255),
    ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    $this->assertDatabaseHas('todos', [
        'id' => 'V1StGXR8_Z5jdHi6B-myT',
        'title' => str_repeat('a', 255),
        'completed' => false,
    ]);
});

test('store()メソッドでデータベースにタイムゾーン付きで保存される', function () {
    $nanoidClient = mock(Client::class);
    $nanoidClient->shouldReceive('generateId')
        ->once()
        ->andReturn('V1StGXR8_Z5jdHi6B-myT');

    $repository = app(TodoRepository::class);
    $service = new CreateTodoService($repository, $nanoidClient);

    app()->instance(CreateTodoService::class, $service);

    $response = $this->post('/todos', [
        'title' => 'タイムゾーンテストTodo',
    ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    // データベースから取得してタイムゾーン情報を確認
    $todo = \App\Models\Todo::find('V1StGXR8_Z5jdHi6B-myT');
    expect($todo)->not->toBeNull();
    expect($todo->created_at)->toBeInstanceOf(\Carbon\Carbon::class);
    expect($todo->updated_at)->toBeInstanceOf(\Carbon\Carbon::class);

    // タイムゾーン情報が含まれていることを確認（timestamptz型）
    $createdAtString = $todo->created_at->toIso8601String();
    expect($createdAtString)->toContain('T'); // ISO 8601形式
    // UTCタイムゾーン（Zまたは+00:00形式）
    expect($createdAtString)->toMatch('/Z|\+00:00/');
});
