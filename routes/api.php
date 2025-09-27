<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\TeacherController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\AssignmentController;
use App\Http\Controllers\Api\QuizController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// CSRF route for Vue
Route::get('/sanctum/csrf-cookie', function() {
    return response()->json(['csrf_token' => csrf_token()]);
});

// Test endpoint
Route::get('/test', function() {
    return response()->json(['message' => 'API is working', 'timestamp' => now()]);
});

// Public routes with rate limiting
Route::middleware(['throttle:10,1'])->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/register-debug', function(Request $request) {
        return response()->json([
            'received_data' => $request->all(),
            'headers' => $request->headers->all(),
            'method' => $request->method()
        ]);
    });
    Route::post('/create-payment-intent', [\App\Http\Controllers\Api\StripeController::class, 'createPaymentIntent']);
    Route::post('/enroll-student', function(Request $request) {
        try {
            $request->validate([
                'course_id' => 'required|exists:courses,id',
                'student_name' => 'required|string',
                'student_email' => 'required|email',
                'student_phone' => 'nullable|string',
            ]);

            $course = \App\Models\Course::find($request->course_id);
            
            // Check if user exists
            $user = \App\Models\User::where('email', $request->student_email)->first();
            if (!$user) {
                $temporaryPassword = \Str::random(12);
                $user = \App\Models\User::create([
                    'name' => $request->student_name,
                    'email' => $request->student_email,
                    'phone' => $request->student_phone,
                    'password' => \Hash::make($temporaryPassword),
                    'role' => 'student',
                ]);
                
                // Send credentials via email
                try {
                    \Mail::to($user->email)->send(new \App\Mail\StudentCredentials($user, $temporaryPassword));
                } catch (\Exception $e) {
                    \Log::error('Failed to send credentials email', ['error' => $e->getMessage()]);
                }
            }
            
            // Create enrollment with pending status
            $enrollment = \App\Models\Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'paid_amount' => $course->price,
                'status' => 'pending',
                'enrolled_at' => now(),
            ]);
            
            \Log::info('Enrollment created', ['id' => $enrollment->id, 'status' => $enrollment->status]);
            
            return response()->json([
                'success' => true,
                'message' => 'Enrollment successful! Awaiting admin approval.',
                'data' => ['enrollment_id' => $enrollment->id]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Enrollment failed: ' . $e->getMessage()
            ], 500);
        }
    });
    Route::post('/enroll-student-simple', function(Request $request) {
        try {
            $course = \App\Models\Course::find($request->course_id);
            if (!$course) {
                return response()->json(['success' => false, 'message' => 'Course not found'], 404);
            }
            
            $user = \App\Models\User::where('email', $request->student_email)->first();
            if (!$user) {
                $temporaryPassword = \Str::random(12);
                $user = \App\Models\User::create([
                    'name' => $request->student_name,
                    'email' => $request->student_email,
                    'phone' => $request->student_phone,
                    'password' => \Hash::make($temporaryPassword),
                    'role' => 'student',
                ]);
                
                // Send credentials via email
                try {
                    \Mail::to($user->email)->send(new \App\Mail\StudentCredentials($user, $temporaryPassword));
                } catch (\Exception $e) {
                    \Log::error('Failed to send credentials email', ['error' => $e->getMessage()]);
                }
            }
            
            $enrollment = \App\Models\Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'paid_amount' => $course->price,
                'enrolled_at' => now(),
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Enrollment successful!',
                'data' => ['enrollment_id' => $enrollment->id]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    });
    Route::post('/register-and-enroll', [\App\Http\Controllers\Api\EnrollmentController::class, 'registerAndEnroll']);
});

Route::get('/courses', [\App\Http\Controllers\Api\CourseEnrollmentController::class, 'getCourses']);

// Test route
Route::get('/test-teacher', function() {
    return ['message' => 'Test route working'];
});

// Check authentication for enrollment
Route::post('/check-auth', function() {
    return response()->json([
        'authenticated' => auth()->check(),
        'user' => auth()->user()
    ]);
});

// Protected enrollment - requires authentication
Route::middleware('auth:sanctum')->post('/enroll', function(Request $request) {
    $request->validate([
        'course_name' => 'required|string',
        'course_id' => 'required|exists:courses,id',
        'amount' => 'required|numeric|min:0',
        'payment_method' => 'required|string',
        'transaction_id' => 'required|string'
    ]);

    $enrollment = \App\Models\Enrollment::create([
        'user_id' => auth()->id(),
        'course_id' => $request->course_id,
        'paid_amount' => (float) $request->amount,
        'amount' => (float) $request->amount,
        'payment_method' => $request->payment_method,
        'status' => 'pending',
        'enrolled_at' => now()
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Enrollment successful! Awaiting approval.',
        'data' => [
            'enrollment_id' => $enrollment->id,
            'course_name' => $request->course_name,
            'amount' => $enrollment->amount,
            'status' => 'pending'
        ]
    ]);
});

// Register and enroll in one step
Route::post('/register-and-enroll', [\App\Http\Controllers\Api\EnrollmentController::class, 'registerAndEnroll']);

// Login after enrollment for existing users
Route::post('/login-and-enroll', function(Request $request) {
    $request->validate([
        'email' => 'required|email|max:255',
        'password' => 'required|min:8|max:255',
        'course_name' => 'required|string|max:255',
        'course_id' => 'required|integer|exists:courses,id',
        'amount' => 'required|numeric|min:0|max:99999.99',
        'payment_method' => 'required|string|in:stripe,paypal,bank_transfer',
        'transaction_id' => 'required|string|max:255'
    ]);
    
    // Rate limiting for login attempts
    $key = 'login_attempts:' . $request->ip();
    $attempts = \Cache::get($key, 0);
    if ($attempts >= 5) {
        return response()->json([
            'success' => false,
            'message' => 'Too many login attempts. Please try again later.'
        ], 429);
    }
    
    // Attempt login
    if (!\Auth::attempt($request->only('email', 'password'))) {
        \Cache::put($key, $attempts + 1, 900); // 15 minutes
        return response()->json([
            'success' => false,
            'message' => 'Invalid login credentials'
        ], 401);
    }
    
    \Cache::forget($key); // Clear attempts on successful login
    $user = \Auth::user();
    
    // Sanitize inputs
    $courseName = \App\Services\SanitizationService::sanitizeInput($request->course_name);
    $paymentMethod = \App\Services\SanitizationService::sanitizeInput($request->payment_method);
    $transactionId = \App\Services\SanitizationService::sanitizeInput($request->transaction_id);
    
    // Create enrollment
    $enrollment = \App\Models\Enrollment::create([
        'student_id' => $user->id,
        'course_name' => $courseName,
        'course_id' => $request->course_id,
        'amount' => $request->amount,
        'payment_method' => $paymentMethod,
        'transaction_id' => $transactionId,
        'payment_status' => 'paid',
        'payment_date' => now(),
        'enrollment_status' => 'pending'
    ]);
    
    // Send email
    try {
        \Mail::to($user->email)->send(new \App\Mail\PaymentReceived($enrollment, $user));
    } catch (\Exception $e) {
        \Log::error('Email failed', ['error' => $e->getMessage(), 'user_id' => $user->id]);
    }
    
    $token = $user->createToken('auth-token')->plainTextToken;
    
    return response()->json([
        'success' => true,
        'message' => 'Login and enrollment successful!',
        'data' => [
            'user' => $user->only(['id', 'name', 'email', 'role']),
            'enrollment' => $enrollment->only(['id', 'course_name', 'amount', 'enrollment_status']),
            'token' => $token
        ]
    ]);
});

// Protected routes with CSRF protection
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    // Session Management
    Route::post('/extend-session', [\App\Http\Controllers\Api\SessionController::class, 'extendSession']);
    Route::get('/check-session', [\App\Http\Controllers\Api\SessionController::class, 'checkSession']);
    
    // Student Dashboard API
    Route::prefix('student')->group(function () {
        Route::get('/dashboard/stats', [\App\Http\Controllers\Api\StudentDashboardController::class, 'stats']);
        Route::get('/recent-activity', [\App\Http\Controllers\Api\StudentDashboardController::class, 'recentActivity']);
        Route::get('/upcoming-classes', [\App\Http\Controllers\Api\StudentDashboardController::class, 'upcomingClasses']);
        Route::get('/notifications', [\App\Http\Controllers\Api\StudentDashboardController::class, 'notifications']);
        Route::get('/courses', [\App\Http\Controllers\Api\CourseController::class, 'enrolled']);
        Route::get('/assignments', [\App\Http\Controllers\Api\AssignmentController::class, 'index']);
        Route::post('/assignments/{assignment}/submit', [\App\Http\Controllers\Api\AssignmentController::class, 'submit']);
        Route::get('/exams', [\App\Http\Controllers\Api\ExamController::class, 'index']);
        Route::get('/payments', [\App\Http\Controllers\Api\PaymentController::class, 'index']);
        Route::post('/payments', [\App\Http\Controllers\Api\PaymentController::class, 'store']);
        Route::post('/notifications/{notification}/read', [\App\Http\Controllers\Api\NotificationController::class, 'markAsRead']);
        Route::post('/notifications/mark-all-read', [\App\Http\Controllers\Api\NotificationController::class, 'markAllAsRead']);
    });
    
    // Teacher Dashboard API
    Route::prefix('teacher')->group(function () {
        Route::get('/dashboard/stats', [\App\Http\Controllers\Api\TeacherDashboardController::class, 'stats']);
        Route::get('/recent-activity', [\App\Http\Controllers\Api\TeacherDashboardController::class, 'recentActivity']);
        Route::get('/upcoming-classes', [\App\Http\Controllers\Api\TeacherDashboardController::class, 'upcomingClasses']);
        Route::get('/notifications', [\App\Http\Controllers\Api\TeacherDashboardController::class, 'notifications']);
        Route::get('/courses', [\App\Http\Controllers\Api\TeacherController::class, 'courses']);
        Route::post('/courses', [\App\Http\Controllers\Api\TeacherCourseController::class, 'store']);
        Route::put('/courses/{course}', [\App\Http\Controllers\Api\TeacherCourseController::class, 'update']);
        Route::get('/courses/{course}/students', [\App\Http\Controllers\Api\TeacherCourseController::class, 'students']);
        Route::get('/assigned-students', [\App\Http\Controllers\Api\TeacherController::class, 'assignedStudents']);
        
        Route::get('/test', function() {
            return ['message' => 'Teacher test route working'];
        });
        Route::get('/pending-submissions', [\App\Http\Controllers\Api\TeacherController::class, 'pendingSubmissions']);
        Route::post('/notifications/{notification}/read', [\App\Http\Controllers\Api\NotificationController::class, 'markAsRead']);
        Route::post('/notifications/mark-all-read', [\App\Http\Controllers\Api\NotificationController::class, 'markAllAsRead']);
    });
    
    // Legacy endpoints for backward compatibility
    Route::get('/dashboard/stats', [\App\Http\Controllers\Api\DashboardController::class, 'stats']);
    Route::get('/courses/enrolled', [\App\Http\Controllers\Api\CourseController::class, 'enrolled']);
    
    // Teacher Routes (Protected)
    Route::middleware('role:teacher')->prefix('teacher')->group(function () {
        Route::get('/dashboard-stats', [\App\Http\Controllers\Api\TeacherDashboardController::class, 'getDashboardStats']);
        Route::get('/my-students', [\App\Http\Controllers\Api\TeacherController::class, 'myStudents']);
        Route::get('/assigned-students', function() {
            $teacherId = auth()->id();
            $assignments = \DB::table('teacher_student_assignments')
                ->join('users', 'teacher_student_assignments.student_id', '=', 'users.id')
                ->join('courses', 'teacher_student_assignments.course_id', '=', 'courses.id')
                ->where('teacher_student_assignments.teacher_id', $teacherId)
                ->select(
                    'users.id as student_id',
                    'users.name as student_name', 
                    'users.email as student_email',
                    'courses.title as course_title',
                    'teacher_student_assignments.assigned_at'
                )
                ->get();
                
            return response()->json([
                'success' => true,
                'data' => $assignments
            ]);
        });
        
        Route::post('/live-classes', [\App\Http\Controllers\Api\LiveClassController::class, 'scheduleClass']);
        Route::get('/live-classes', [\App\Http\Controllers\Api\LiveClassController::class, 'getTeacherClasses']);
        Route::get('/dashboard', [TeacherController::class, 'getDashboardStats']);
        Route::get('/courses', [\App\Http\Controllers\Api\TeacherController::class, 'courses']);
        Route::get('/assigned-students', [\App\Http\Controllers\Api\TeacherController::class, 'assignedStudents']);
        Route::get('/courses/{courseId}/students', [\App\Http\Controllers\Api\TeacherController::class, 'students']);
        Route::get('/pending-submissions', [\App\Http\Controllers\Api\TeacherController::class, 'pendingSubmissions']);
        Route::post('/grade-assignment/{submissionId}', [\App\Http\Controllers\Api\TeacherController::class, 'gradeAssignment']);
    });
    
    // Student Routes (Protected)
    Route::middleware('role:student')->prefix('student')->group(function () {
        Route::get('/live-classes', [\App\Http\Controllers\Api\LiveClassController::class, 'getStudentClasses']);
    });
    
    // Course Routes
    Route::get('/courses', [CourseController::class, 'index']);
    Route::get('/courses/{id}', [CourseController::class, 'show']);
    
    // Course enrollment details
    Route::get('/courses/{id}/enrollment-details', function($id) {
        $course = \App\Models\Course::with('instructor')->find($id);
        if (!$course) {
            return response()->json(['error' => 'Course not found'], 404);
        }
        return response()->json([
            'success' => true,
            'course' => [
                'id' => $course->id,
                'title' => $course->title,
                'description' => $course->description,
                'price' => $course->price ?? 50,
                'instructor' => $course->instructor->name ?? 'TBA',
                'duration' => $course->duration ?? '4 weeks',
                'level' => $course->level ?? 'Beginner'
            ]
        ]);
    });
    
    // Student Routes
    Route::middleware('role:student')->group(function () {
        Route::post('/enroll', [\App\Http\Controllers\Student\EnrollmentController::class, 'enroll']);
    });
});

// Health and monitoring endpoints
Route::get('/health', [\App\Http\Controllers\HealthController::class, 'check'])->name('health.check');
Route::get('/metrics', [\App\Http\Controllers\HealthController::class, 'metrics'])->name('health.metrics');
Route::get('/version', [\App\Http\Controllers\HealthController::class, 'version'])->name('health.version');

// Public API routes (no authentication required)
Route::prefix('public')->group(function () {
    Route::get('/courses', [\App\Http\Controllers\Api\CourseController::class, 'publicCourses']);
    Route::get('/courses/{id}', [\App\Http\Controllers\Api\CourseController::class, 'show']);
    
    Route::get('/hero-sections/{page?}', function($page = 'home') {
        $heroSections = \App\Models\HeroSection::where('is_active', true)
            ->where('page', $page)
            ->get();
        return response()->json(['success' => true, 'data' => $heroSections]);
    });
    
    Route::get('/testimonials', function() {
        $testimonials = \App\Models\Testimonial::where('is_active', true)->get();
        return response()->json(['success' => true, 'data' => $testimonials]);
    });
    
    Route::get('/events', function() {
        $events = \App\Models\Event::where('event_date', '>=', now())->get();
        return response()->json(['success' => true, 'data' => $events]);
    });
    
    Route::get('/featured-courses', function() {
        $courses = \App\Models\Course::with('instructor:id,name')
            ->where('status', 'published')
            ->take(6)
            ->get();
        return response()->json(['success' => true, 'data' => $courses]);
    });
    
    Route::get('/blog-posts', function() {
        $posts = \App\Models\BlogPost::where('status', 'published')
            ->with('author:id,name')
            ->latest()
            ->get();
        return response()->json(['success' => true, 'data' => $posts]);
    });
    
    // Teacher Routes
    Route::prefix('teacher')->group(function () {
        Route::get('/dashboard', [TeacherController::class, 'dashboard']);
        Route::get('/courses', [TeacherController::class, 'courses']);
        Route::post('/courses', [TeacherController::class, 'createCourse']);
        Route::put('/courses/{id}', [TeacherController::class, 'updateCourse']);
        Route::post('/courses/{courseId}/lessons', [TeacherController::class, 'createLesson']);
        Route::post('/courses/{courseId}/assignments', [TeacherController::class, 'createAssignment']);
        Route::post('/courses/{courseId}/quizzes', [TeacherController::class, 'createQuiz']);
        Route::get('/courses/{courseId}/students', [TeacherController::class, 'students']);
        Route::get('/pending-submissions', [TeacherController::class, 'pendingSubmissions']);
        Route::post('/grade-assignment/{submissionId}', [TeacherController::class, 'gradeAssignment']);
    });
});