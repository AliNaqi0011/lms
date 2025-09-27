<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ReportsController;
use Illuminate\Support\Facades\Route;

// Root serves the Vue SPA
Route::view('/', 'frontend.index');

// Dashboard routing based on user role (server-side)
Route::get('/dashboard', function () {
    $user = auth()->user();

    if (!$user || !$user->role) {
        return redirect('/login');
    }

    switch ($user->role) {
        case 'super_admin':
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'teacher':
            return redirect('/teacher');
        case 'student':
            return redirect('/student');
        default:
            return redirect('/login');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin dashboard (Blade)
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.dashboard');

// Profile routes (Blade)
Route::middleware(['auth', 'web'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes (Blade backoffice)
Route::middleware(['auth', 'verified', 'admin', 'web'])->prefix('admin')->name('admin.')->group(function () {
    // Courses
    Route::resource('courses', CourseController::class);
    Route::patch('courses/{course}/approve', [CourseController::class, 'approve'])->name('courses.approve');

    // Course Lessons
    Route::resource('courses.lessons', LessonController::class)->except(['show']);

    // Categories
    Route::resource('categories', CategoryController::class);

    // Settings
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::patch('settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::get('settings/payments', [SettingsController::class, 'payments'])->name('settings.payments');
    Route::get('settings/integrations', [SettingsController::class, 'integrations'])->name('settings.integrations');
    Route::get('settings/notifications', [SettingsController::class, 'notifications'])->name('settings.notifications');

    // Reports
    Route::get('reports', [ReportsController::class, 'index'])->name('reports.index');
    Route::get('reports/enrollments', [ReportsController::class, 'enrollments'])->name('reports.enrollments');
    Route::get('reports/teachers', [ReportsController::class, 'teachers'])->name('reports.teachers');
    Route::get('reports/financial', [ReportsController::class, 'financial'])->name('reports.financial');

    // Teachers
    Route::resource('teachers', \App\Http\Controllers\Admin\TeacherController::class);
});

// Payment Routes
Route::middleware(['auth', 'web'])->prefix('payments')->name('payments.')->group(function () {
    Route::post('process', [\App\Http\Controllers\PaymentController::class, 'process'])->name('process');
    Route::get('success', [\App\Http\Controllers\PaymentController::class, 'success'])->name('success');
    Route::get('cancel', [\App\Http\Controllers\PaymentController::class, 'cancel'])->name('cancel');
    Route::post('webhook', [\App\Http\Controllers\PaymentController::class, 'webhook'])->name('webhook');
});

// Quick admin login (development only)
if (app()->environment('local')) {
    Route::get('/admin-login', function () {
        $admin = \App\Models\User::where('email', 'admin@islamiclms.com')->first();
        if ($admin && $admin->role !== 'super_admin') {
            $admin->update(['role' => 'super_admin']);
        }
        if ($admin) {
            \Auth::login($admin);
            return redirect()->route('admin.dashboard');
        }
        return redirect('/login');
    });
}

require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';

// SPA Frontend Routes (Public + Auth-protected via SPA)
// Must be last: serve Vue app for any non-admin, non-api path
Route::get('/{any}', function () {
    return view('frontend.index');
})->where('any', '^(?!admin|api|storage|_debugbar|horizon|telescope).*$');
