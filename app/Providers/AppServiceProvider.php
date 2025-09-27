<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\Assignment;
use App\Observers\EnrollmentObserver;
use App\Observers\CourseObserver;
use App\Observers\AssignmentObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Enrollment::observe(EnrollmentObserver::class);
        Course::observe(CourseObserver::class);
        Assignment::observe(AssignmentObserver::class);
    }
}
