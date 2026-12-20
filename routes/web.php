
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/students');

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

});

Route::middleware('auth')->group(function () {

    Route::get('courses/search', [CourseController::class, 'search'])->name('courses.search');

    Route::get('/students/data', [StudentController::class, 'data'])->name('students.data');
    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});
