<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('results', function (Blueprint $table) {
            // Only add foreign key if it doesn't already exist
            if (!Schema::hasColumn('results', 'student_id')) {
                $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            } else {
                // Drop existing foreign key if any, then re-add cleanly
                try {
                    $table->dropForeign(['student_id']);
                } catch (\Exception $e) {
                    // ignore if not exists
                }
                $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('results', function (Blueprint $table) {
            try {
                $table->dropForeign(['student_id']);
            } catch (\Exception $e) {
                //
            }
        });
    }
};
