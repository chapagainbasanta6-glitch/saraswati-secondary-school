<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
{
    if (!Schema::hasTable('teachers')) {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('password');
            $table->string('class');
            $table->string('stream');
            $table->timestamps();
        });
    }
}
    public function down(): void
    {
        Schema::dropIfExists('holidays');
        Schema::dropIfExists('student_attendances');
        Schema::dropIfExists('class_teachers');
    }
};
