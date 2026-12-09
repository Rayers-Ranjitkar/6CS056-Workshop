<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

// Public homepage
Route::get('/', function () {
    return view('welcome');
});

// Routes accessible only to guests
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');
});

// Routes accessible only to authenticated users
Route::middleware('auth')->group(function () {

    // Placing it before rources because "search" may be treated as a course ID.
    Route::get(
        'courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');

    Route::resource('courses', CourseController::class);

    //added this workshop5
        Route::get(
        '/students/data',
        [StudentController::class, 'data']
    )->name('students.data');

    Route::resource('students', StudentController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});