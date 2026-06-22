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
        // 1. Only run if the study_materials table actually exists
        if (Schema::hasTable('study_materials')) {
            Schema::table('study_materials', function (Blueprint $table) {

                // 2. Safely add description column
                if (!Schema::hasColumn('study_materials', 'description')) {
                    if (Schema::hasColumn('study_materials', 'title')) {
                        $table->text('description')->nullable()->after('title');
                    } else {
                        $table->text('description')->nullable();
                    }
                }

                // 3. Safely add subject column
                if (!Schema::hasColumn('study_materials', 'subject')) {
                    if (Schema::hasColumn('study_materials', 'stream')) {
                        $table->string('subject')->nullable()->after('stream');
                    } else {
                        $table->string('subject')->nullable();
                    }
                }

                // 4. Safely add file_name column
                if (!Schema::hasColumn('study_materials', 'file_name')) {
                    if (Schema::hasColumn('study_materials', 'file')) {
                        $table->string('file_name')->nullable()->after('file');
                    } else {
                        $table->string('file_name')->nullable();
                    }
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('study_materials')) {
            Schema::table('study_materials', function (Blueprint $table) {
                $columns = [];
                if (Schema::hasColumn('study_materials', 'description')) $columns[] = 'description';
                if (Schema::hasColumn('study_materials', 'subject')) $columns[] = 'subject';
                if (Schema::hasColumn('study_materials', 'file_name')) $columns[] = 'file_name';

                if (!empty($columns)) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
