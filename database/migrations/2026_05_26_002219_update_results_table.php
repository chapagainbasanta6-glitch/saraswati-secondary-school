<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('results', function (Blueprint $table) {
            if (!Schema::hasColumn('results', 'theory'))
                $table->integer('theory')->default(0);

            if (!Schema::hasColumn('results', 'practical'))
                $table->integer('practical')->default(0);

            if (!Schema::hasColumn('results', 'total'))
                $table->integer('total')->default(0);

            if (!Schema::hasColumn('results', 'grade'))
                $table->string('grade')->nullable();

            if (!Schema::hasColumn('results', 'gpa'))
                $table->float('gpa')->default(0);

            if (!Schema::hasColumn('results', 'remarks'))
                $table->string('remarks')->nullable();

            if (!Schema::hasColumn('results', 'student_name'))
                $table->string('student_name')->nullable();

            if (!Schema::hasColumn('results', 'teacher_name'))
                $table->string('teacher_name')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('results', function (Blueprint $table) {
            $table->dropColumn(['theory','practical','total','grade','gpa','remarks','student_name','teacher_name']);
        });
    }
};
