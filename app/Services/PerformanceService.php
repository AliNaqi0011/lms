<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class PerformanceService
{
    public static function optimizeQueries()
    {
        // Enable query caching
        DB::enableQueryLog();
        
        // Add database indexes
        self::addDatabaseIndexes();
        
        // Optimize images
        self::optimizeImages();
    }

    private static function addDatabaseIndexes()
    {
        $indexes = [
            'users' => ['email', 'role', 'created_at'],
            'courses' => ['status', 'instructor_id', 'category_id', 'created_at'],
            'enrollments' => ['student_id', 'course_id', 'status', 'created_at'],
            'lessons' => ['course_id', 'order'],
            'assignments' => ['course_id', 'due_date'],
        ];

        foreach ($indexes as $table => $columns) {
            foreach ($columns as $column) {
                try {
                    DB::statement("CREATE INDEX IF NOT EXISTS idx_{$table}_{$column} ON {$table} ({$column})");
                } catch (\Exception $e) {
                    // Index might already exist
                }
            }
        }
    }

    private static function optimizeImages()
    {
        // Image optimization logic
        $imagePath = public_path('images');
        if (is_dir($imagePath)) {
            $images = glob($imagePath . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
            foreach ($images as $image) {
                self::compressImage($image);
            }
        }
    }

    private static function compressImage($imagePath)
    {
        $info = getimagesize($imagePath);
        if ($info === false) return;

        $image = null;
        switch ($info['mime']) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($imagePath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($imagePath);
                break;
            case 'image/gif':
                $image = imagecreatefromgif($imagePath);
                break;
        }

        if ($image) {
            imagejpeg($image, $imagePath, 85); // 85% quality
            imagedestroy($image);
        }
    }

    public static function preloadCriticalData()
    {
        // Preload frequently accessed data
        Cache::remember('critical:courses', 3600, function () {
            return \App\Models\Course::with('instructor')
                ->where('status', 'published')
                ->take(10)
                ->get();
        });

        Cache::remember('critical:categories', 3600, function () {
            return \App\Models\Category::where('is_active', true)->get();
        });
    }

    public static function minifyAssets()
    {
        $cssFiles = glob(public_path('css/*.css'));
        $jsFiles = glob(public_path('js/*.js'));

        foreach ($cssFiles as $file) {
            $content = file_get_contents($file);
            $minified = preg_replace('/\s+/', ' ', $content);
            $minified = str_replace(['; ', ' {', '{ ', ' }', '} '], [';', '{', '{', '}', '}'], $minified);
            file_put_contents(str_replace('.css', '.min.css', $file), $minified);
        }

        foreach ($jsFiles as $file) {
            $content = file_get_contents($file);
            $minified = preg_replace('/\s+/', ' ', $content);
            file_put_contents(str_replace('.js', '.min.js', $file), $minified);
        }
    }
}