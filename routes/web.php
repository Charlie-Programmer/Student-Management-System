<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;

// Redirect to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest Routes (Login and Register)
Route::middleware('guest')->group(function () {

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [StudentController::class, 'index'])
        ->name('dashboard');

    // Create Student
    Route::post('/students', [StudentController::class, 'store'])
        ->name('students.store');

    // Update Student
    Route::put('/students/{student}', [StudentController::class, 'update'])
        ->name('students.update');

    // Delete Student
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])
        ->name('students.destroy');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
