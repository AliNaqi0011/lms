<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_student_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->timestamp('assigned_at');
            $table->timestamps();
            
            $table->unique(['teacher_id', 'student_id', 'course_id'], 'teacher_student_course_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_student_assignments');
    }
};