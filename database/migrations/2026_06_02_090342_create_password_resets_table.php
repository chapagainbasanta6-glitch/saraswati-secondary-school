<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('password_reset_requests', function (Blueprint $table) {
            $table->id();

            // Link to teacher (hard delete cascades)
            $table->foreignId('teacher_id')
                  ->constrained('teachers')
                  ->onDelete('cascade');

            // Teacher's email at time of request (for quick lookup / audit)
            $table->string('email');

            // Workflow status
            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending');

            // Token generated only when admin approves
            $table->string('token', 64)->unique()->nullable();
            $table->timestamp('token_expires_at')->nullable();

            // Optional note from admin (reason for rejection, etc.)
            $table->text('admin_note')->nullable();

            // One active request per teacher at a time
            $table->boolean('is_used')->default(false);

            $table->timestamps();

            // Index for fast status filtering in admin dashboard
            $table->index(['status', 'created_at']);
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_requests');
    }
};
