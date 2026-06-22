<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Changed from Schema::table to Schema::create to build the table from scratch
        Schema::create('homeworks', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Added this because the columns below are ordered "after('title')"
            $table->text('description')->nullable();
            $table->string('class')->nullable();
            $table->string('stream')->nullable();
            $table->string('subject')->nullable();
            $table->date('due_date')->nullable();
            $table->string('file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Drop the whole table if you roll back
        Schema::dropIfExists('homeworks');
    }
};
