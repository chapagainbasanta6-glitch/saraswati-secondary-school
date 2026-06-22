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
        // Switch to Schema::table to safely append these crucial columns to the existing table
        Schema::table('attendances', function (Blueprint $table) {

            if (!Schema::hasColumn('attendances', 'teacher_id')) {
                $table->foreignId('teacher_id')->nullable()->constrained('users')->onDelete('cascade');
            }

            if (!Schema::hasColumn('attendances', 'student_name')) {
                $table->string('student_name')->nullable();
            }

            if (!Schema::hasColumn('attendances', 'class')) {
                $table->string('class')->nullable();
            }

            if (!Schema::hasColumn('attendances', 'stream')) {
                $table->string('stream')->nullable();
            }

            if (!Schema::hasColumn('attendances', 'date')) {
                $table->date('date')->nullable();
            }

            if (!Schema::hasColumn('attendances', 'status')) {
                $table->enum('status', ['present', 'absent', 'late'])->default('present');
            }

            if (!Schema::hasColumn('attendances', 'note')) {
                $table->text('note')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('attendances', 'teacher_id')) $columns[] = 'teacher_id';
            if (Schema::hasColumn('attendances', 'student_name')) $columns[] = 'student_name';
            if (Schema::hasColumn('attendances', 'class')) $columns[] = 'class';
            if (Schema::hasColumn('attendances', 'stream')) $columns[] = 'stream';
            if (Schema::hasColumn('attendances', 'date')) $columns[] = 'date';
            if (Schema::hasColumn('attendances', 'status')) $columns[] = 'status';
            if (Schema::hasColumn('attendances', 'note')) $columns[] = 'note';

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
