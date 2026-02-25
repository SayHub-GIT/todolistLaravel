<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');});

Route::resource('sensor', SensorController::class);
Route::resource('todo', TodoController::class);
Route::resource('task', TaskController::class);
Route::patch('/task/{task}/edit-title', [TaskController::class,'editTitle'])->name('task.editTitle');