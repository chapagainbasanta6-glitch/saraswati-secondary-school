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
        // 1. If it doesn't exist at all, create the core foundation safely
        if (!Schema::hasTable('homeworks')) {
            Schema::create('homeworks', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->timestamps();
            });
        } else {
            // 2. If it was already created by an earlier file, make sure 'title' exists
            Schema::table('homeworks', function (Blueprint $table) {
                if (!Schema::hasColumn('homeworks', 'title')) {
                    $table->string('title')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homeworks');
    }
};
