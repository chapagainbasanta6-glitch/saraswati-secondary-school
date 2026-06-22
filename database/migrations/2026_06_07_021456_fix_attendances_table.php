=<?php
// database/migrations/xxxx_fix_attendances_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Add class_name if it doesn't exist
            if (!Schema::hasColumn('attendances', 'class_name')) {
                $table->string('class_name')->nullable()->after('student_name');
            }
            // Add is_holiday if it doesn't exist
            if (!Schema::hasColumn('attendances', 'is_holiday')) {
                $table->boolean('is_holiday')->default(false)->after('status');
            }
            // Add holiday_reason if it doesn't exist
            if (!Schema::hasColumn('attendances', 'holiday_reason')) {
                $table->string('holiday_reason')->nullable()->after('is_holiday');
            }
            // Make teacher_id nullable (React portal has no auth)
            $table->unsignedBigInteger('teacher_id')->nullable()->change();
            // Make status nullable (holidays have no status)
            $table->string('status')->nullable()->change();
        });

        // Copy existing 'class' column data into 'class_name'
        if (Schema::hasColumn('attendances', 'class')) {
            \DB::statement('UPDATE attendances SET class_name = `class` WHERE class_name IS NULL');
        }
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['class_name', 'is_holiday', 'holiday_reason']);
        });
    }
};
