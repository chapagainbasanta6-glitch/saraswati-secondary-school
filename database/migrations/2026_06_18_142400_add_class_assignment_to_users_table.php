<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('assigned_class')->nullable()->after('email'); // e.g., "9", "11", "Nursery"
            $table->enum('assigned_stream', ['General', 'Technical'])->default('General')->after('assigned_class');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['assigned_class', 'assigned_stream']);
        });
    }
};
