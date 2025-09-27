<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Enrollments indexes
        Schema::table('enrollments', function (Blueprint $table) {
            $table->index(['user_id', 'status']);
            $table->index(['course_id', 'status']);
            $table->index('enrolled_at');
        });

        // Assignments indexes
        Schema::table('assignments', function (Blueprint $table) {
            $table->index(['course_id', 'due_date']);
            $table->index('created_at');
        });

        // Assignment submissions indexes
        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->index(['assignment_id', 'user_id']);
            $table->index(['status', 'submitted_at']);
        });

        // Quizzes indexes
        Schema::table('quizzes', function (Blueprint $table) {
            $table->index('course_id');
        });

        // Lessons indexes
        Schema::table('lessons', function (Blueprint $table) {
            $table->index(['course_id', 'order']);
        });

        // Lesson progress indexes
        Schema::table('lesson_progress', function (Blueprint $table) {
            $table->index(['user_id', 'lesson_id']);
            $table->index(['user_id', 'is_completed']);
        });

        // Courses indexes
        Schema::table('courses', function (Blueprint $table) {
            $table->index(['instructor_id', 'status']);
            $table->index(['status', 'created_at']);
            $table->index('category_id');
        });

        // Hero sections indexes
        Schema::table('hero_sections', function (Blueprint $table) {
            $table->index('is_active');
        });

        // Testimonials indexes
        Schema::table('testimonials', function (Blueprint $table) {
            if (!Schema::hasIndex('testimonials', 'testimonials_is_active_index')) {
                $table->index('is_active');
            }
        });

        // Events indexes
        Schema::table('events', function (Blueprint $table) {
            $table->index('event_date');
        });

        // Blog posts indexes
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->index(['status', 'published_at']);
            $table->index('author_id');
        });
    }

    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['course_id', 'status']);
            $table->dropIndex(['enrolled_at']);
        });

        Schema::table('assignments', function (Blueprint $table) {
            $table->dropIndex(['course_id', 'due_date']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->dropIndex(['assignment_id', 'user_id']);
            $table->dropIndex(['status', 'submitted_at']);
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropIndex(['course_id']);
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->dropIndex(['course_id', 'order']);
        });

        Schema::table('lesson_progress', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'lesson_id']);
            $table->dropIndex(['user_id', 'is_completed']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropIndex(['instructor_id', 'status']);
            $table->dropIndex(['status', 'created_at']);
            $table->dropIndex(['category_id']);
        });

        Schema::table('hero_sections', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['event_date']);
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
            $table->dropIndex(['author_id']);
        });
    }
};