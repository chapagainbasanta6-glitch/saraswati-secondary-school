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
        Schema::table('users', function (Blueprint $table) {

            // Only add columns if they do not already exist
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('student');
            }

            if (!Schema::hasColumn('users', 'class')) {
                $table->string('class')->nullable();
            }

            if (!Schema::hasColumn('users', 'stream')) {
                $table->string('stream')->nullable();
            }

            if (!Schema::hasColumn('users', 'subject')) {
                $table->string('subject')->nullable();
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }

            if (Schema::hasColumn('users', 'class')) {
                $table->dropColumn('class');
            }

            if (Schema::hasColumn('users', 'stream')) {
                $table->dropColumn('stream');
            }

            if (Schema::hasColumn('users', 'subject')) {
                $table->dropColumn('subject');
            }

        });
    }
};
