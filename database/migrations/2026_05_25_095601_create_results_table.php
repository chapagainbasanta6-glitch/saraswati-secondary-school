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
        Schema::create('results', function (Blueprint $table) {
    $table->id();

    $table->foreignId('student_id')->constrained('users')->onDelete('cascade');

    $table->string('class');
    $table->string('stream');
    $table->string('subject');

    $table->integer('theory')->default(0);
    $table->integer('practical')->default(0);
    $table->integer('total')->default(0);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};
