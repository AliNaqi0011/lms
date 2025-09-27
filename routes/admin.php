<?php

use Illuminate\Support\Facades\Route;

// Additional admin routes
Route::middleware(['auth', 'verified', 'admin', 'web'])->prefix('admin')->name('admin.')->group(function () {
    
    // Analytics
    Route::get('analytics', function() {
        return view('admin.analytics.index');
    })->name('analytics');
    
    // Students Management
    Route::get('students', [\App\Http\Controllers\Admin\StudentController::class, 'index'])->name('students.index');
    
    // Enrollment Management
    Route::get('enrollments', [\App\Http\Controllers\Admin\EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::post('enrollments/{id}/approve', [\App\Http\Controllers\Admin\EnrollmentController::class, 'approve'])->name('enrollments.approve');
    Route::post('enrollments/{id}/test-approve', function(Request $request, $id) {
        try {
            \DB::table('enrollments')->where('id', $id)->update([
                'status' => 'active',
                'teacher_id' => $request->input('teacher_id')
            ]);
            return response()->json(['message' => 'Success via test route']);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    });
    Route::post('enrollments/{id}/reject', [\App\Http\Controllers\Admin\EnrollmentController::class, 'reject'])->name('enrollments.reject');
    Route::get('enrollments/{id}', [\App\Http\Controllers\Admin\EnrollmentController::class, 'show'])->name('enrollments.show');
    
    // Payment webhook
    Route::post('payment/webhook', [\App\Http\Controllers\PaymentController::class, 'webhook'])->name('payment.webhook');
    
    // Instructors Management
    Route::get('instructors', function() {
        return view('admin.instructors.index');
    })->name('instructors.index');
    
    // Payments Management
    Route::get('payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('payments.index');
    
    // Certificates Management
    Route::get('certificates', function() {
        return view('admin.certificates.index');
    })->name('certificates.index');
    
    // Website Management
    Route::get('website', function() {
        return view('admin.website.index');
    })->name('website.index');
    
    // Blog Management
    Route::get('blog', function() {
        return view('admin.blog.index');
    })->name('blog.index');
    
    // Media Library
    Route::get('media', function() {
        return view('admin.media.index');
    })->name('media.index');
    
    // Activity Logs
    Route::get('logs', function() {
        return view('admin.logs.index');
    })->name('logs.index');
    
    // AJAX Routes for real-time updates
    Route::get('ajax/dashboard-stats', [\App\Http\Controllers\Admin\AjaxController::class, 'getDashboardStats'])->name('ajax.dashboard-stats');
    Route::get('ajax/recent-activity', [\App\Http\Controllers\Admin\AjaxController::class, 'getRecentActivity'])->name('ajax.recent-activity');
    Route::get('ajax/enrollment-chart', [\App\Http\Controllers\Admin\AjaxController::class, 'getEnrollmentChart'])->name('ajax.enrollment-chart');
    
});