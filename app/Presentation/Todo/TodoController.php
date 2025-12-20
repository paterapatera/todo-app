<?php

namespace App\Presentation\Todo;

use App\Application\Todo\Services\CreateTodoService;
use App\Presentation\Todo\StoreTodoRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class TodoController extends \App\Http\Controllers\Controller
{
    public function __construct(
        private CreateTodoService $createTodoService
    ) {}

    /**
     * Todo追加ページを表示する。
     */
    public function create(): Response
    {
        return Inertia::render('todos/create');
    }

    /**
     * Todoを作成する。
     */
    public function store(StoreTodoRequest $request): RedirectResponse
    {
        /** @var array{title: string} $validated */
        $validated = $request->validated();
        $this->createTodoService->create($validated);

        return back();
    }
}
