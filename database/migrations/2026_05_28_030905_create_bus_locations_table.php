<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bus_locations', function (Blueprint $table) {
            $table->id();
            $table->decimal('latitude', 10, 8)->default(26.6583689);
            $table->decimal('longitude', 11, 8)->default(87.6895765);
            $table->string('driver_name')->default('School Bus Driver');
            $table->boolean('is_active')->default(false);
            $table->timestamp('last_updated')->nullable();
            $table->timestamps();
        });

        // Insert default row — bus starts at school location
        DB::table('bus_locations')->insert([
            'latitude'     => 26.6583689,
            'longitude'    => 87.6895765,
            'driver_name'  => 'School Bus Driver',
            'is_active'    => false,
            'last_updated' => now(),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('bus_locations');
    }
};
