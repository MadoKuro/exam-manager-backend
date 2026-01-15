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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // e.g., 'REQUEST_APPROVED', 'ROOM_CHANGE'
            $table->string('title');
            $table->text('message');
            $table->json('target_roles'); // e.g., ['student'], ['teacher', 'student']
            $table->foreignId('target_user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            // Index for efficient queries
            $table->index(['target_user_id', 'read_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
