<?php

use App\Presentation\Todo\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/todos/create'))->name('home');

Route::get('todos/create', [TodoController::class, 'create'])->name('todos.create');
Route::post('todos', [TodoController::class, 'store'])->name('todos.store');
