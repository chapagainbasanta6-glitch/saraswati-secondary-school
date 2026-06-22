<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
{
    Schema::create('leaves', function (Blueprint $table) {
        $table->id();
        $table->string('student_name');
        $table->string('class');
        $table->string('stream')->nullable();
        $table->date('from_date');
        $table->date('to_date');
        $table->text('reason');
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->text('teacher_note')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('leaves');
}
};
