<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CourseController;
use App\Http\Controllers\Api\V1\StudentController;
use App\Http\Controllers\Api\V1\TeacherController;
use Illuminate\Support\Facades\Route;

// V1 API Routes
Route::prefix('v1')->name('api.v1.')->group(function () {
    
    // Public routes with rate limiting
    Route::middleware(['throttle:auth'])->group(function () {
        Route::post('/auth/login', [AuthController::class, 'login'])->name('login');
        Route::post('/auth/register', [AuthController::class, 'register'])->name('register');
        Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
    });
    
    // Public content routes
    Route::middleware(['throttle:api'])->group(function () {
        Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/{id}', [CourseController::class, 'show'])->name('courses.show');
        Route::get('/health', function () {
            return response()->json([
                'status' => 'ok',
                'version' => '1.0',
                'timestamp' => now()->toISOString()
            ]);
        })->name('health');
    });
    
    // Protected routes
    Route::middleware(['auth:sanctum', 'throttle:authenticated'])->group(function () {
        
        // Authentication
        Route::post('/auth/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/auth/me', [AuthController::class, 'me'])->name('me');
        
        // Student routes
        Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {
            Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
            Route::get('/courses', [StudentController::class, 'courses'])->name('courses');
            Route::get('/progress', [StudentController::class, 'progress'])->name('progress');
        });
        
        // Teacher routes
        Route::middleware(['role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
            Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
            Route::get('/courses', [TeacherController::class, 'courses'])->name('courses');
            Route::get('/students', [TeacherController::class, 'students'])->name('students');
        });
    });
});