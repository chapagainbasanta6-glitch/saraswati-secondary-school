<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('attendances');

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('teacher_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('cascade');

            $table->string('class_name');
            $table->string('stream')->nullable();
            $table->string('student_name');

            $table->date('date');
            $table->enum('status', ['P', 'A', 'L'])->nullable();
            $table->boolean('is_holiday')->default(false);
            $table->string('holiday_reason')->nullable();

            $table->timestamps();

            $table->unique(['student_name', 'class_name', 'date'], 'unique_student_class_date');
            $table->index(['class_name', 'date']);
            $table->index(['teacher_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
