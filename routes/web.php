<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TurtleController;

// Перенаправление с главной страницы на список черепах
Route::redirect('/', '/turtles');

// CRUD-маршруты для работы с черепахами
Route::resource('turtles', TurtleController::class);
