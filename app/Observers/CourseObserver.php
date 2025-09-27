<?php

namespace App\Observers;

use App\Models\Course;
use App\Services\CacheService;

class CourseObserver
{
    public function created(Course $course)
    {
        CacheService::clearTeacherCache($course->instructor_id);
    }

    public function updated(Course $course)
    {
        CacheService::clearTeacherCache($course->instructor_id);
        CacheService::clearCourseCache($course->id);
    }

    public function deleted(Course $course)
    {
        CacheService::clearTeacherCache($course->instructor_id);
    }
}