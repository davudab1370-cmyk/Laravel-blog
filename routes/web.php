<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', [PageController::class, 'about']);


Route::get('/posts', [PageController::class, 'index']);
Route::get('/posts/create', [PageController::class, 'create']);
Route::post('/posts', [PageController::class, 'store']);
Route::get('/posts/{id}', [PageController::class, 'show']);

Route::get('/posts/{id}/edit', [PageController::class, 'edit']);
Route::delete('/posts/{id}', [PageController::class, 'destroy']);

Route::post('/posts/{id}/update', [PageController::class, 'update']);