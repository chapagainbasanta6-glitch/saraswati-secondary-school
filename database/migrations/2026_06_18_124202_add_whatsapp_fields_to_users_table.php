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
            // Only add 'subject' if it doesn't exist yet
            if (!Schema::hasColumn('users', 'subject')) {
                $table->string('subject')->nullable()->after('role');
            }

            // Only add 'whatsapp_status' if it doesn't exist yet
            if (!Schema::hasColumn('users', 'whatsapp_status')) {
                $table->string('whatsapp_status')->default('active')->after('subject');
            }

            // Only add 'callmebot_apikey' if it doesn't exist yet
            if (!Schema::hasColumn('users', 'callmebot_apikey')) {
                $table->string('callmebot_apikey')->nullable()->after('whatsapp_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('users', 'subject')) $columns[] = 'subject';
            if (Schema::hasColumn('users', 'whatsapp_status')) $columns[] = 'whatsapp_status';
            if (Schema::hasColumn('users', 'callmebot_apikey')) $columns[] = 'callmebot_apikey';

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
