<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Check if 'class_name' already exists before trying to create it
            if (!Schema::hasColumn('attendances', 'class_name')) {
                $table->string('class_name')->nullable()->after('id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (Schema::hasColumn('attendances', 'class_name')) {
                $table->dropColumn('class_name');
            }
        });
    }
};
