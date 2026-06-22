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
            // 1. Cleanly drop the old single-string column if it exists
            if (Schema::hasColumn('users', 'assigned_class')) {
                $table->dropColumn('assigned_class');
            }

            // 2. Add the JSON data column to store multiple classes
            // For example: ["Nursery", "KG", "Class 9 (Technical)", "Class 10"]
            $table->json('assigned_classes')->nullable()->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // If we roll back, drop the JSON column and restore the old one
            if (Schema::hasColumn('users', 'assigned_classes')) {
                $table->dropColumn('assigned_classes');
            }
            $table->string('assigned_class')->nullable()->after('password');
        });
    }
};
