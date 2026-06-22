<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('identity_card_settings', function (Blueprint $table) {
            $table->id();
            $table->string('school_name')->default('Saraswati Secondary School');
            $table->string('school_address')->nullable();
            $table->string('school_phone')->nullable();
            $table->string('school_email')->nullable();
            $table->string('school_website')->nullable();
            $table->string('logo_path')->nullable();         // uploaded logo
            $table->string('card_design')->default('classic'); // classic | modern | gradient | minimal
            $table->string('card_shape')->default('rounded'); // rounded | sharp | circle-photo
            $table->string('card_size')->default('standard'); // standard | cr80 | a6
            $table->string('primary_color')->default('#0a1628');
            $table->string('accent_color')->default('#f0a500');
            $table->string('text_color')->default('#ffffff');
            $table->string('bg_color')->default('#ffffff');
            $table->string('valid_from')->nullable();
            $table->string('valid_until')->nullable();
            $table->string('principal_name')->nullable();
            $table->string('principal_signature_path')->nullable();
            $table->string('stamp_path')->nullable();
            $table->boolean('show_barcode')->default(false);
            $table->boolean('show_photo')->default(true);
            $table->timestamps();
        });

        // Add photo column to users table if not exists
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'photo')) {
                $table->string('photo')->nullable()->after('plain_password');
            }
            if (!Schema::hasColumn('users', 'address')) {
                $table->string('address')->nullable()->after('photo');
            }
            if (!Schema::hasColumn('users', 'iemis')) {
                $table->string('iemis')->nullable()->after('address'); // IEMIS number
            }
            if (!Schema::hasColumn('users', 'guardian_name')) {
                $table->string('guardian_name')->nullable()->after('iemis');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('identity_card_settings');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['photo', 'address', 'iemis', 'guardian_name']);
        });
    }
};
