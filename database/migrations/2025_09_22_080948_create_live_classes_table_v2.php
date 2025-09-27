<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('live_classes')) {
            Schema::create('live_classes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('teacher_id');
                $table->unsignedBigInteger('course_id')->nullable();
                $table->string('title');
                $table->text('description')->nullable();
                $table->datetime('scheduled_at');
                $table->integer('duration')->default(60); // minutes
                $table->string('zoom_meeting_id')->nullable();
                $table->text('join_url')->nullable();
                $table->text('start_url')->nullable();
                $table->string('password')->nullable();
                $table->enum('status', ['scheduled', 'live', 'completed', 'cancelled'])->default('scheduled');
                $table->timestamps();
                
                $table->foreign('teacher_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
                $table->index(['teacher_id', 'scheduled_at']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('live_classes');
    }
};