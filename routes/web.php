<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::get('/register', [App\Http\Controllers\AuthController::class, 'register']);

// TODO : Rubah jadi jika sudah login
Route::middleware(['auth'])->group(function () {});

Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index']);
Route::get('/edit-profile', [App\Http\Controllers\ProfileController::class, 'editView']);
Route::get('/course-profile', [App\Http\Controllers\ProfileController::class, 'courseView']);
Route::get('/review-profile', [App\Http\Controllers\ProfileController::class, 'reviewView']);
Route::get('/about-profile', [App\Http\Controllers\ProfileController::class, 'aboutView']);
Route::get('/message-profile', [App\Http\Controllers\ProfileController::class, 'messageView']);
