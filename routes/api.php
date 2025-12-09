<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskController;

Route::apiResource('categories', CategoryController::class)->only([
    'index',
    'show'
]);

Route::apiResource('tasks', TaskController::class)->only([
    'index',
    'show',
    'store',
    'update',
    'destroy'
]);
