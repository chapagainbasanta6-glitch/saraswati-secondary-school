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
    Schema::table('gallery_items', function (Blueprint $table) {
        $table->unsignedBigInteger('uploaded_by')->nullable()->after('file');
        $table->foreign('uploaded_by')->references('id')->on('users')->nullOnDelete();
    });
}

public function down(): void
{
    Schema::table('gallery_items', function (Blueprint $table) {
        $table->dropForeign(['uploaded_by']);
        $table->dropColumn('uploaded_by');
    });
}
};
