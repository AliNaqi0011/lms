<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class CacheService
{
    const COURSES_TTL = 3600; // 1 hour
    const USER_DATA_TTL = 1800; // 30 minutes
    const API_RESPONSE_TTL = 300; // 5 minutes

    public static function getCourses($page = 1)
    {
        return Cache::remember("courses:page:{$page}", self::COURSES_TTL, function () use ($page) {
            return \App\Models\Course::with(['instructor:id,name', 'category:id,name'])
                ->where('status', 'published')
                ->paginate(12, ['*'], 'page', $page);
        });
    }

    public static function getUserDashboard($userId)
    {
        return Cache::remember("user:dashboard:{$userId}", self::USER_DATA_TTL, function () use ($userId) {
            $user = \App\Models\User::find($userId);
            return [
                'enrollments' => $user->enrollments()->count(),
                'completed_courses' => $user->enrollments()->where('status', 'completed')->count(),
                'in_progress' => $user->enrollments()->where('status', 'active')->count(),
            ];
        });
    }

    public static function getPopularCourses()
    {
        return Cache::remember('courses:popular', self::COURSES_TTL, function () {
            return \App\Models\Course::withCount('enrollments')
                ->orderBy('enrollments_count', 'desc')
                ->take(6)
                ->get();
        });
    }

    public static function invalidateUserCache($userId)
    {
        Cache::forget("user:dashboard:{$userId}");
        Cache::forget("student:courses:{$userId}");
        Cache::forget("student:assignments:{$userId}");
    }

    public static function invalidateCourseCache()
    {
        Cache::tags(['courses'])->flush();
        Redis::del(Redis::keys('*courses*'));
    }

    public static function clearTeacherCache($teacherId)
    {
        Cache::forget("teacher:courses:{$teacherId}");
        Cache::forget("teacher:dashboard:{$teacherId}");
    }

    public static function warmupCache()
    {
        // Warm up frequently accessed data
        self::getPopularCourses();
        self::getCourses(1);
        
        // Cache testimonials
        Cache::remember('testimonials:active', self::COURSES_TTL, function () {
            return \App\Models\Testimonial::where('is_active', true)->get();
        });
    }
}