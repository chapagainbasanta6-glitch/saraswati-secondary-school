<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Only run if the students table actually exists
        if (Schema::hasTable('students')) {
            Schema::table('students', function (Blueprint $table) {

                // 2. Safely add parent_phone if it's missing
                if (!Schema::hasColumn('students', 'parent_phone')) {
                    if (Schema::hasColumn('students', 'class')) {
                        $table->string('parent_phone', 20)->nullable()->after('class');
                    } else {
                        $table->string('parent_phone', 20)->nullable();
                    }
                }

                // 3. Safely add callmebot_apikey if it's missing
                if (!Schema::hasColumn('students', 'callmebot_apikey')) {
                    if (Schema::hasColumn('students', 'parent_phone')) {
                        $table->string('callmebot_apikey', 50)->nullable()->after('parent_phone');
                    } else {
                        $table->string('callmebot_apikey', 50)->nullable();
                    }
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('students')) {
            Schema::table('students', function (Blueprint $table) {
                $columns = [];
                if (Schema::hasColumn('students', 'parent_phone')) $columns[] = 'parent_phone';
                if (Schema::hasColumn('students', 'callmebot_apikey')) $columns[] = 'callmebot_apikey';

                if (!empty($columns)) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
