<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Optimize users table
        Schema::table('users', function (Blueprint $table) {
            $table->index(['email', 'role']);
            $table->index('created_at');
        });

        // Optimize courses table
        Schema::table('courses', function (Blueprint $table) {
            $table->index(['status', 'created_at']);
            $table->index('category_id');
            $table->index('instructor_id');
        });

        // Optimize enrollments table
        Schema::table('enrollments', function (Blueprint $table) {
            $table->index(['student_id', 'course_id']);
            $table->index(['payment_status', 'enrollment_status']);
            $table->index('created_at');
        });

        // Optimize lessons table
        if (Schema::hasTable('lessons')) {
            Schema::table('lessons', function (Blueprint $table) {
                $table->index(['course_id', 'order']);
            });
        }

        // Optimize sessions table for performance
        if (Schema::hasTable('sessions')) {
            Schema::table('sessions', function (Blueprint $table) {
                $table->index('last_activity');
            });
        }
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['email', 'role']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropIndex(['status', 'created_at']);
            $table->dropIndex(['category_id']);
            $table->dropIndex(['instructor_id']);
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropIndex(['student_id', 'course_id']);
            $table->dropIndex(['payment_status', 'enrollment_status']);
            $table->dropIndex(['created_at']);
        });

        if (Schema::hasTable('lessons')) {
            Schema::table('lessons', function (Blueprint $table) {
                $table->dropIndex(['course_id', 'order']);
            });
        }

        if (Schema::hasTable('sessions')) {
            Schema::table('sessions', function (Blueprint $table) {
                $table->dropIndex(['last_activity']);
            });
        }
    }
};