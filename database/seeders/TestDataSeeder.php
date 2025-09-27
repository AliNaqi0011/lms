<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Enrollment;
use App\Models\Assignment;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::whereHas('role', fn($q) => $q->where('slug', 'teacher'))->first();
        $student = User::whereHas('role', fn($q) => $q->where('slug', 'student'))->first();
        
        // Create additional courses
        $courses = Course::factory(5)->create(['instructor_id' => $teacher->id]);
        
        foreach ($courses as $course) {
            // Create lessons for each course
            Lesson::factory(random_int(5, 10))->create([
                'course_id' => $course->id,
                'order' => fn() => Lesson::where('course_id', $course->id)->count() + 1
            ]);
            
            // Create assignments
            Assignment::factory(random_int(2, 5))->create([
                'course_id' => $course->id,
                'due_date' => now()->addDays(random_int(7, 30))
            ]);
            
            // Enroll student
            Enrollment::firstOrCreate([
                'user_id' => $student->id,
                'course_id' => $course->id,
            ], [
                'paid_amount' => $course->price,
                'enrolled_at' => now()->subDays(random_int(1, 30)),
            ]);
        }
    }
}