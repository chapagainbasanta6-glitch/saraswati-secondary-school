<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notices', function (Blueprint $table) {
            $table->string('category')->nullable()->after('title');
            $table->text('short')->nullable()->after('category');
            $table->text('details')->nullable()->after('short');
            $table->date('date')->nullable()->after('details');
            $table->text('image')->nullable()->after('date');
        });
    }

    public function down(): void
    {
        Schema::table('notices', function (Blueprint $table) {
            $table->dropColumn(['category', 'short', 'details', 'date', 'image']);
        });
    }
};
