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
        // Add status column to exams table
        Schema::table('exams', function (Blueprint $table) {
            $table->enum('status', ['Scheduled', 'Completed', 'Cancelled'])->default('Scheduled')->after('notes');
        });

        // Create pivot table for exam <-> group (many-to-many)
        Schema::create('exam_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->foreignId('group_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['exam_id', 'group_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_groups');
        
        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
