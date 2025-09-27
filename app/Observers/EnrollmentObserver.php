<?php

namespace App\Observers;

use App\Models\Enrollment;
use App\Services\CacheService;

class EnrollmentObserver
{
    public function created(Enrollment $enrollment)
    {
        CacheService::clearEnrollmentCache($enrollment->user_id, $enrollment->course_id);
    }

    public function updated(Enrollment $enrollment)
    {
        CacheService::clearEnrollmentCache($enrollment->user_id, $enrollment->course_id);
    }

    public function deleted(Enrollment $enrollment)
    {
        CacheService::clearEnrollmentCache($enrollment->user_id, $enrollment->course_id);
    }
}