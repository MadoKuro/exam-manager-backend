<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create specializations table
        Schema::create('specializations', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('code')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insert default specialization
        DB::table('specializations')->insert([
            'name' => 'Computer Science',
            'code' => 'CS',
            'description' => 'Study of computation, information, and automation',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Add specialization_id foreign key to students table
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('specialization_id')->nullable()->after('group_id')->constrained('specializations')->nullOnDelete();
        });

        // Get the Computer Science specialization ID
        $csId = DB::table('specializations')->where('name', 'Computer Science')->value('id');

        // Update all existing students to have Computer Science specialization
        DB::table('students')->whereNull('specialization_id')->update(['specialization_id' => $csId]);

        // Drop the old text specialization column if it exists
        if (Schema::hasColumn('students', 'specialization')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropColumn('specialization');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Re-add the text specialization column
        Schema::table('students', function (Blueprint $table) {
            $table->string('specialization')->nullable()->after('group_id');
        });

        // Get specialization names and update students
        $students = DB::table('students')
            ->join('specializations', 'students.specialization_id', '=', 'specializations.id')
            ->select('students.id', 'specializations.name')
            ->get();

        foreach ($students as $student) {
            DB::table('students')->where('id', $student->id)->update(['specialization' => $student->name]);
        }

        // Drop foreign key and column
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['specialization_id']);
            $table->dropColumn('specialization_id');
        });

        // Drop specializations table
        Schema::dropIfExists('specializations');
    }
};
