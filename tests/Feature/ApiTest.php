<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles
        Role::create(['name' => 'Student', 'slug' => 'student']);
        Role::create(['name' => 'Teacher', 'slug' => 'teacher']);
        Role::create(['name' => 'Admin', 'slug' => 'super_admin']);
    }

    public function test_api_login()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role_id' => 1
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password'
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure(['success', 'token', 'user']);
    }

    public function test_student_dashboard_stats()
    {
        $user = User::factory()->create(['role_id' => 1]);
        
        $response = $this->actingAs($user, 'sanctum')
                        ->getJson('/api/dashboard/stats');

        $response->assertStatus(200)
                ->assertJsonStructure(['success', 'data']);
    }

    public function test_courses_api()
    {
        Category::factory()->create();
        Course::factory()->create(['status' => 'published']);

        $response = $this->getJson('/api/courses');

        $response->assertStatus(200)
                ->assertJsonStructure(['success', 'data']);
    }
}