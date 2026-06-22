<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->unique(); // e.g. S0001
            $table->string('name');
            $table->integer('roll_no');
            $table->string('stream'); // general | technical
            $table->string('class');  // e.g. Class 9 | Tech 11 (Comp)
            $table->string('parent_phone', 15);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
