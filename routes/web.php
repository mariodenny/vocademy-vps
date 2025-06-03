<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::post('/submit-login', [AuthController::class, 'loginAction'])->name('submit-login');
Route::get('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register');
Route::post('/submit-register', [AuthController::class, 'registerAction'])->name('submit-register');
Route::get('/mentor-page', [App\Http\Controllers\AuthController::class, 'mentor'])->name('mentor-page');

// TODO : Rubah jadi jika sudah login
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
    Route::get('/edit-profile', [App\Http\Controllers\ProfileController::class, 'editView'])->name('edit-profile');

    Route::get('/my-course', [App\Http\Controllers\ProfileController::class, 'courseView'])->name('my-course');
    Route::get('/my-course/{id}', [App\Http\Controllers\ProfileController::class, 'courseDetailView'])->name('my-course-detail');
    Route::post('/my-course/{id}', [App\Http\Controllers\ProfileController::class, 'updateCourseDetail'])->name('update-course-detail');
    Route::delete('/my-course/{id}', [App\Http\Controllers\ProfileController::class, 'courseDelete'])->name('my-course-delete');

    Route::get('/course-edit-chapter/{id}', [App\Http\Controllers\CourseController::class, 'editChapter'])->name('edit-chapter');
    Route::post('/course-edit-chapter/{id}', [App\Http\Controllers\CourseController::class, 'updateChapter'])->name('update-chapter');
    Route::post('/course-delete-chapter/{id}', [App\Http\Controllers\CourseController::class, 'deleteChapter'])->name('delete-chapter');
    Route::post('/course-add-chapter', [App\Http\Controllers\CourseController::class, 'addChapter'])->name('add-chapter');
    Route::get('/course-view-chapter/{id}', [App\Http\Controllers\CourseController::class, 'viewChapter'])->name('view-chapter');

    Route::get('/blog', [App\Http\Controllers\BlogController::class, 'index'])->name('blog');
    Route::get('/detail-blog', [App\Http\Controllers\BlogController::class, 'indexDetail'])->name('detail-blog');
    Route::get('/search-result', [App\Http\Controllers\HomeController::class, 'searchResult'])->name('search-result');
    Route::get('/course-detail', [App\Http\Controllers\HomeController::class, 'courseDetail'])->name('course-detail');
    Route::get('/course-profile', [App\Http\Controllers\ProfileController::class, 'courseView'])->name('course-profile');
    Route::get('/review-profile', [App\Http\Controllers\ProfileController::class, 'reviewView'])->name('review-profile');
    Route::get('/about-profile', [App\Http\Controllers\ProfileController::class, 'aboutView'])->name('about-profile');
    Route::get('/message-profile', [App\Http\Controllers\ProfileController::class, 'messageView'])->name('message-profile');

    Route::get('/shopping-cart', [App\Http\Controllers\HomeController::class, 'shoppingCart'])->name('shopping-cart');
    Route::get('/checkout', [App\Http\Controllers\HomeController::class, 'checkout'])->name('checkout');
    Route::get('/buyed-course', [App\Http\Controllers\HomeController::class, 'buyedCourse'])->name('buyed-course');
});
