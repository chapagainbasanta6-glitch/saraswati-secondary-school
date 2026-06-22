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
        // Drop old single unique constraint
        $table->dropUnique('users_roll_no_unique');

        // Add combined unique constraint
        $table->unique(['roll_no', 'class'], 'users_roll_no_class_unique');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropUnique('users_roll_no_class_unique');
        $table->unique('roll_no', 'users_roll_no_unique');
    });
}
};
