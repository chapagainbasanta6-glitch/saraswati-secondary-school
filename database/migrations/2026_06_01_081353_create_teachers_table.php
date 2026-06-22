<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('teacher_id')->unique(); // T001, ADM, etc.
            $table->string('name');
            $table->string('password');
            $table->enum('role', ['teacher', 'admin'])->default('teacher');
            $table->json('assigned_classes'); // ["general|Class 9", "general|Class 10"]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
