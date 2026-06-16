<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public routes
Route::get('/posts', [PageController::class, 'index']);
Route::get('/posts/create', [PageController::class, 'create'])->middleware('auth');
Route::get('/posts/{id}', [PageController::class, 'show']);

// Protected routes
Route::middleware('auth')->group(function () {
    Route::post('/posts', [PageController::class, 'store']);
    Route::get('/posts/{id}/edit', [PageController::class, 'edit']);
    Route::post('/posts/{id}/update', [PageController::class, 'update']);
    Route::delete('/posts/{id}', [PageController::class, 'destroy']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', function () {
    return redirect('/posts');
})->middleware('auth')->name('dashboard');

require __DIR__.'/auth.php';