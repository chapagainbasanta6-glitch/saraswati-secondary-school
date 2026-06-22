<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->string('class_name'); // e.g., "9", "11", "Nursery"
            $table->enum('stream', ['General', 'Technical']);
            $table->enum('status', ['P', 'A', 'L']); // Present, Absent, Late
            $table->date('attendance_date'); // Gregorian date for indexing/sorting
            $table->string('nepali_date'); // Saved format e.g., "2083-03-04"
            $table->timestamps();

            // Prevent duplicate entries for a student on the same day
            $table->unique(['student_id', 'attendance_date'], 'student_daily_attendance_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_marks');
    }
};
