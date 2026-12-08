<?php

use App\Http\Controllers\HabitatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TurtleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return to_route('turtles.index');
});

Route::get('/dashboard', function () {
    return to_route('turtles.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Маршруты для работы с черепахами
Route::resource('turtles', TurtleController::class)
    ->only(['create', 'store', 'edit', 'update', 'destroy'])
    ->middleware('auth');

// Общедоступный каталог и просмотр черепахи
Route::resource('turtles', TurtleController::class)
    ->only(['index', 'show']);

// Места обитания выбранной черепахи
Route::prefix('turtles/{turtle}/habitats')->name('habitats.')->controller(HabitatController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::middleware('auth')->group(function () {
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
    });
});

// Просмотр черепах конкретного пользователя
Route::get('/users/{user:name}/turtles', [TurtleController::class, 'index'])
    ->middleware('auth')
    ->name('users.turtles');

Route::middleware('auth')->prefix('users/{user:name}')->name('users.')->group(function () {
    Route::post('/befriend', [UserController::class, 'befriend'])->name('befriend');
    Route::post('/unfriend', [UserController::class, 'unfriend'])->name('unfriend');
    Route::get('/feed', [UserController::class, 'feed'])->name('feed');
});

// Просмотр списка пользователей
Route::get('/users', [UserController::class, 'index'])
    ->middleware('auth')
    ->name('users.index');

// Восстановление удалённой черепахи
Route::post('/turtles/{id}/restore', [TurtleController::class, 'restore'])
    ->middleware(['auth', 'can:admin-only'])
    ->name('turtles.restore');

// Окончательное удаление черепахи
Route::post('/turtles/{id}/purge', [TurtleController::class, 'purge'])
    ->middleware(['auth', 'can:admin-only'])
    ->name('turtles.purge');