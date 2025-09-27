<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('live_classes', function (Blueprint $table) {
            // Add new columns
            if (!Schema::hasColumn('live_classes', 'course_id')) {
                $table->unsignedBigInteger('course_id')->nullable()->after('teacher_id');
                $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            }
            
            // Rename columns if they exist
            if (Schema::hasColumn('live_classes', 'duration_minutes')) {
                $table->renameColumn('duration_minutes', 'duration');
            }
            
            if (Schema::hasColumn('live_classes', 'zoom_join_url')) {
                $table->renameColumn('zoom_join_url', 'join_url');
            }
            
            if (Schema::hasColumn('live_classes', 'zoom_start_url')) {
                $table->renameColumn('zoom_start_url', 'start_url');
            }
            
            if (Schema::hasColumn('live_classes', 'zoom_password')) {
                $table->renameColumn('zoom_password', 'password');
            }
        });
    }

    public function down()
    {
        Schema::table('live_classes', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropColumn('course_id');
            $table->renameColumn('duration', 'duration_minutes');
            $table->renameColumn('join_url', 'zoom_join_url');
            $table->renameColumn('start_url', 'zoom_start_url');
            $table->renameColumn('password', 'zoom_password');
        });
    }
};