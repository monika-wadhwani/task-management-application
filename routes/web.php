<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

Route::resource('tasks', TaskController::class)->only(['index', 'store', 'update', 'destroy']);

Route::resource('projects', ProjectController::class)->only(['index', 'store', 'destroy']);
Route::post('/tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');