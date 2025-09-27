<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add missing foreign key constraints with proper cascading
        Schema::table('hero_sections', function (Blueprint $table) {
            $table->index(['is_active', 'order']);
            $table->index('page');
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->index('is_active');
            $table->index('rating');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->index('event_date');
            $table->index(['event_date', 'is_active']);
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->foreign('author_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['status', 'published_at']);
            $table->index('author_id');
            $table->index('slug');
        });

        Schema::table('page_contents', function (Blueprint $table) {
            $table->index(['page', 'section']);
        });

        // Add composite unique constraints
        Schema::table('enrollments', function (Blueprint $table) {
            $table->unique(['user_id', 'course_id']);
        });

        Schema::table('lesson_progress', function (Blueprint $table) {
            $table->unique(['user_id', 'lesson_id']);
        });

        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->unique(['assignment_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::table('hero_sections', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'order']);
            $table->dropIndex(['page']);
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['rating']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['event_date']);
            $table->dropIndex(['event_date', 'is_active']);
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropForeign(['author_id']);
            $table->dropIndex(['status', 'published_at']);
            $table->dropIndex(['author_id']);
            $table->dropIndex(['slug']);
        });

        Schema::table('page_contents', function (Blueprint $table) {
            $table->dropIndex(['page', 'section']);
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'course_id']);
        });

        Schema::table('lesson_progress', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'lesson_id']);
        });

        Schema::table('assignment_submissions', function (Blueprint $table) {
            $table->dropUnique(['assignment_id', 'user_id']);
        });
    }
};