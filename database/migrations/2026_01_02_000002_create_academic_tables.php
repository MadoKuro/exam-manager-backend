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
        // Academic Years
        Schema::create('years', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "2024-2025"
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        // Semesters
        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('year_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Fall 2024", "Spring 2025"
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamps();
        });

        // Levels (e.g., L1, L2, L3, M1, M2)
        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('semester_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "License 1"
            $table->string('code'); // e.g., "L1"
            $table->timestamps();
        });

        // Groups (student groups within a level)
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Group A", "Group B"
            $table->integer('capacity')->default(30);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('groups');
        Schema::dropIfExists('levels');
        Schema::dropIfExists('semesters');
        Schema::dropIfExists('years');
    }
};
