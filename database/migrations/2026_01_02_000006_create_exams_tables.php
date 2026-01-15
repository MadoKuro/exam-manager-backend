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
        // Exams
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->time('start_time');
            $table->integer('duration'); // in minutes
            $table->enum('type', ['Written', 'Oral', 'Practical', 'Online', 'TP'])->default('Written');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Pivot table: Exam <-> Room (many-to-many)
        Schema::create('exam_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->foreignId('room_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['exam_id', 'room_id']);
        });

        // Pivot table: Exam <-> Teacher (surveillants, many-to-many)
        Schema::create('exam_surveillants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['exam_id', 'teacher_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_surveillants');
        Schema::dropIfExists('exam_rooms');
        Schema::dropIfExists('exams');
    }
};
