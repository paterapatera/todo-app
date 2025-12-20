<?php

use App\Presentation\Todo\TodoController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

Route::get('todos/create', [TodoController::class, 'create'])->name('todos.create');
Route::post('todos', [TodoController::class, 'store'])->name('todos.store');

require __DIR__.'/settings.php';
