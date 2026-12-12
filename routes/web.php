
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Course search route (Workshop 5)
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Student data route (Workshop 5)
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student CRUD routes
    Route::resource('students', StudentController::class);

    // Course CRUD routes
    Route::resource('courses', CourseController::class);
});
