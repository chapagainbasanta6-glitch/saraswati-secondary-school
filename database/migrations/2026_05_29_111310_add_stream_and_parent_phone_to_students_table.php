<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Students are stored in 'users' table, so skip this migration
        if (!Schema::hasTable('students')) {
            return;
        }

        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'stream'))
                $table->string('stream')->nullable();

            if (!Schema::hasColumn('students', 'parent_phone'))
                $table->string('parent_phone')->nullable();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('students')) {
            return;
        }

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['stream', 'parent_phone']);
        });
    }
};
