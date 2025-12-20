<?php

use App\Application\Todo\Services\CreateTodoService;
use App\Domain\Todo\Repositories\TodoRepository;
use Hidehalo\Nanoid\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\mock;

uses(RefreshDatabase::class);

test('先頭・末尾の空白文字はバリデーションを通るがTodoTitleでtrimされる', function () {
    $nanoidClient = mock(Client::class);
    $nanoidClient->shouldReceive('generateId')
        ->once()
        ->andReturn('V1StGXR8_Z5jdHi6B-myT');

    $repository = app(TodoRepository::class);
    $service = new CreateTodoService($repository, $nanoidClient);

    app()->instance(CreateTodoService::class, $service);

    // 前後に空白文字がある文字列を送信
    $response = $this->post('/todos', [
        'title' => '  My Todo  ', // 前後にスペース
    ]);

    $response->assertRedirect();
    $response->assertSessionHasNoErrors();

    // バリデーションは通るが、TodoTitle::fromString()でtrim()されるため、
    // 実際に保存される値は "My Todo" になる（前後の空白が削除される）
    $this->assertDatabaseHas('todos', [
        'id' => 'V1StGXR8_Z5jdHi6B-myT',
        'title' => 'My Todo', // trimされた値
    ]);
});
