<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notices', function (Blueprint $table) {
            // Target 'content' instead of 'description'
            if (Schema::hasColumn('notices', 'content')) {
                $table->text('content')->nullable()->default(null)->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('notices', function (Blueprint $table) {
            if (Schema::hasColumn('notices', 'content')) {
                $table->text('content')->nullable(false)->change();
            }
        });
    }
};
