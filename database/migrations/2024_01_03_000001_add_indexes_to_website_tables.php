<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_sections', function (Blueprint $table) {
            $table->index(['page', 'is_active']);
            $table->index('created_at');
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->index('is_active');
            $table->index('rating');
            $table->index('created_at');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->index(['event_date', 'is_active']);
            $table->index('created_at');
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->index(['status', 'published_at']);
            $table->index('author_id');
            $table->index('created_at');
            $table->fullText(['title', 'content']);
        });

        Schema::table('page_contents', function (Blueprint $table) {
            $table->index(['page', 'section', 'is_active']);
        });

        Schema::table('featured_courses', function (Blueprint $table) {
            $table->index(['is_active', 'order']);
        });
    }

    public function down(): void
    {
        Schema::table('hero_sections', function (Blueprint $table) {
            $table->dropIndex(['page', 'is_active']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
            $table->dropIndex(['rating']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['event_date', 'is_active']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropIndex(['status', 'published_at']);
            $table->dropIndex(['author_id']);
            $table->dropIndex(['created_at']);
            $table->dropFullText(['title', 'content']);
        });

        Schema::table('page_contents', function (Blueprint $table) {
            $table->dropIndex(['page', 'section', 'is_active']);
        });

        Schema::table('featured_courses', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'order']);
        });
    }
};