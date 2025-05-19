<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::get('/register', [App\Http\Controllers\AuthController::class, 'register']);

// TODO : Rubah jadi jika sudah login
Route::middleware(['auth'])->group(function () {});

Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
Route::get('/search-result', [App\Http\Controllers\HomeController::class, 'searchResult'])->name('search-result');
Route::get('/course-detail', [App\Http\Controllers\HomeController::class, 'courseDetail'])->name('course-detail');
Route::get('/edit-profile', [App\Http\Controllers\ProfileController::class, 'editView'])->name('edit-profile');
Route::get('/course-profile', [App\Http\Controllers\ProfileController::class, 'courseView'])->name('course-profile');
Route::get('/review-profile', [App\Http\Controllers\ProfileController::class, 'reviewView'])->name('review-profile');
Route::get('/about-profile', [App\Http\Controllers\ProfileController::class, 'aboutView'])->name('about-profile');
Route::get('/message-profile', [App\Http\Controllers\ProfileController::class, 'messageView'])->name('message-profile');
