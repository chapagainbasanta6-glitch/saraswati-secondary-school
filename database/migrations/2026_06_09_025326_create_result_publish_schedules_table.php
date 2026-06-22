<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('result_publish_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('stream');
            $table->string('class');
            $table->date('publish_on');
            $table->boolean('executed')->default(false);
            $table->timestamps();
            $table->unique(['stream', 'class']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('result_publish_schedules');
    }
};
