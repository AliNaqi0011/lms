<?php

namespace App\Observers;

use App\Models\Assignment;
use App\Services\CacheService;
use Illuminate\Support\Facades\Cache;

class AssignmentObserver
{
    public function created(Assignment $assignment)
    {
        $this->clearAssignmentCaches($assignment);
    }

    public function updated(Assignment $assignment)
    {
        $this->clearAssignmentCaches($assignment);
    }

    public function deleted(Assignment $assignment)
    {
        $this->clearAssignmentCaches($assignment);
    }

    private function clearAssignmentCaches(Assignment $assignment)
    {
        // Clear teacher cache
        $course = $assignment->course;
        if ($course) {
            CacheService::clearTeacherCache($course->instructor_id);
        }

        // Clear student caches for enrolled students
        $enrolledUserIds = $assignment->course->enrollments()->pluck('user_id');
        foreach ($enrolledUserIds as $userId) {
            Cache::forget("student_assignments_{$userId}");
        }
    }
}