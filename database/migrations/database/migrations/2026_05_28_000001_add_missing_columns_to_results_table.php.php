<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('results', function (Blueprint $table) {
            if (!Schema::hasColumn('results', 'student_name')) {
                $table->string('student_name')->nullable()->after('student_id');
            }
            if (!Schema::hasColumn('results', 'teacher_name')) {
                $table->string('teacher_name')->nullable()->after('student_name');
            }
            if (!Schema::hasColumn('results', 'grade')) {
                $table->string('grade')->nullable()->after('total');
            }
            if (!Schema::hasColumn('results', 'gpa')) {
                $table->decimal('gpa', 3, 1)->default(0)->after('grade');
            }
            if (!Schema::hasColumn('results', 'remarks')) {
                $table->string('remarks')->nullable()->after('gpa');
            }
            if (!Schema::hasColumn('results', 'full_theory')) {
                $table->integer('full_theory')->default(75)->after('remarks');
            }
            if (!Schema::hasColumn('results', 'full_practical')) {
                $table->integer('full_practical')->default(25)->after('full_theory');
            }
        });
    }

    public function down(): void
    {
        Schema::table('results', function (Blueprint $table) {
            $table->dropColumn([
                'student_name','teacher_name',
                'grade','gpa','remarks',
                'full_theory','full_practical',
            ]);
        });
    }
};
