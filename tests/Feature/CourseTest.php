<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CourseTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $teacher;
    protected $student;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->teacher = User::factory()->create(['role' => 'teacher']);
        $this->student = User::factory()->create(['role' => 'student']);
    }

    public function test_admin_can_create_course()
    {
        $category = Category::factory()->create();
        
        $response = $this->actingAs($this->admin)
                        ->postJson('/admin/courses', [
                            'title' => 'Test Course',
                            'description' => 'Test Description',
                            'category_id' => $category->id,
                            'instructor_id' => $this->teacher->id,
                            'price' => 99.99,
                            'duration_hours' => 40
                        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('courses', ['title' => 'Test Course']);
    }

    public function test_student_cannot_create_course()
    {
        $category = Category::factory()->create();
        
        $response = $this->actingAs($this->student)
                        ->postJson('/admin/courses', [
                            'title' => 'Test Course',
                            'description' => 'Test Description',
                            'category_id' => $category->id,
                            'instructor_id' => $this->teacher->id,
                            'price' => 99.99,
                            'duration_hours' => 40
                        ]);

        $response->assertStatus(403);
    }

    public function test_can_get_published_courses()
    {
        Course::factory()->create(['status' => 'published']);
        Course::factory()->create(['status' => 'draft']);

        $response = $this->getJson('/api/public/courses');

        $response->assertStatus(200)
                ->assertJsonCount(1, 'data.data');
    }
}