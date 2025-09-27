<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CourseManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        Role::create(['name' => 'Admin', 'slug' => 'super_admin']);
        Role::create(['name' => 'Teacher', 'slug' => 'teacher']);
        Role::create(['name' => 'Student', 'slug' => 'student']);
    }

    public function test_admin_can_create_course()
    {
        $admin = User::factory()->create(['role_id' => 1]);
        $teacher = User::factory()->create(['role_id' => 2]);
        $category = Category::factory()->create();

        $response = $this->actingAs($admin)
                        ->post('/admin/courses', [
                            'title' => 'Test Course',
                            'description' => 'Test Description',
                            'category_id' => $category->id,
                            'instructor_id' => $teacher->id,
                            'price' => 99.99,
                            'duration_hours' => 40
                        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('courses', ['title' => 'Test Course']);
    }

    public function test_student_can_enroll_in_course()
    {
        $student = User::factory()->create(['role_id' => 3]);
        $course = Course::factory()->create(['status' => 'published']);

        $response = $this->actingAs($student)
                        ->post('/student/enroll', [
                            'course_id' => $course->id
                        ]);

        $response->assertJson(['message' => 'Enrolled successfully']);
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $student->id,
            'course_id' => $course->id
        ]);
    }

    public function test_course_approval_workflow()
    {
        $admin = User::factory()->create(['role_id' => 1]);
        $course = Course::factory()->create(['status' => 'draft']);

        $response = $this->actingAs($admin)
                        ->patch("/admin/courses/{$course->id}/approve");

        $response->assertRedirect();
        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'status' => 'published'
        ]);
    }
}