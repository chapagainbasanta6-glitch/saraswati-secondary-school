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
        Schema::table('notices', function (Blueprint $table) {
            // Guardrail check: Only execute if 'is_urgent' doesn't exist yet
            if (!Schema::hasColumn('notices', 'is_urgent')) {
                // If 'image' column exists, position it cleanly after it
                if (Schema::hasColumn('notices', 'image')) {
                    $table->boolean('is_urgent')->default(false)->after('image');
                } else {
                    // Otherwise, safely append it to the end of the schema layout
                    $table->boolean('is_urgent')->default(false);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notices', function (Blueprint $table) {
            if (Schema::hasColumn('notices', 'is_urgent')) {
                $table->dropColumn('is_urgent');
            }
        });
    }
};
