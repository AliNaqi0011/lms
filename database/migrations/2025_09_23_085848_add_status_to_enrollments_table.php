<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            if (!Schema::hasColumn('enrollments', 'status')) {
                $table->enum('status', ['pending', 'active', 'cancelled'])->default('pending')->after('course_id');
            } else {
                // Modify existing column
                DB::statement("ALTER TABLE enrollments MODIFY COLUMN status ENUM('pending', 'active', 'cancelled') DEFAULT 'pending'");
            }
        });
    }

    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};