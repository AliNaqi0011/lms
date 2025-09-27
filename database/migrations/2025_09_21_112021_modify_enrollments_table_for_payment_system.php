<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            // Add new columns if they don't exist
            if (!Schema::hasColumn('enrollments', 'course_name')) {
                $table->string('course_name')->after('course_id');
            }
            if (!Schema::hasColumn('enrollments', 'amount')) {
                $table->decimal('amount', 10, 2)->after('course_name');
            }
            if (!Schema::hasColumn('enrollments', 'payment_status')) {
                $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending')->after('amount');
            }
            if (!Schema::hasColumn('enrollments', 'enrollment_status')) {
                $table->enum('enrollment_status', ['pending', 'approved', 'rejected'])->default('pending')->after('payment_status');
            }
            if (!Schema::hasColumn('enrollments', 'teacher_id')) {
                $table->foreignId('teacher_id')->nullable()->constrained('users')->onDelete('set null')->after('enrollment_status');
            }
            if (!Schema::hasColumn('enrollments', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('teacher_id');
            }
            if (!Schema::hasColumn('enrollments', 'transaction_id')) {
                $table->string('transaction_id')->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('enrollments', 'payment_date')) {
                $table->timestamp('payment_date')->nullable()->after('transaction_id');
            }
            if (!Schema::hasColumn('enrollments', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('payment_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropColumn([
                'course_name', 'amount', 'payment_status', 'enrollment_status',
                'teacher_id', 'payment_method', 'transaction_id', 'payment_date', 'approved_at'
            ]);
        });
    }
};