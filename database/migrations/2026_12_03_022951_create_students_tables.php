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
        Schema::create('students', function (Blueprint $table): void {
            $table->id();
            $table->string('nis', 30)->unique();
            $table->string('nisn', 20)->nullable()->unique();
            $table->string('name', 150);
            $table->string('gender', 1);
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('address', 255)->nullable();
            $table->string('origin_school', 150)->nullable();
            $table->string('father_name', 120)->nullable();
            $table->string('mother_name', 120)->nullable();
            $table->string('guardian_name', 120)->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('student_enrollments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->unique(['academic_period_id', 'student_id']);
        });

        Schema::create('student_transfers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('from_classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $table->foreignId('to_classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $table->date('transfer_date');
            $table->string('reason', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('student_mutations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_period_id')->nullable()->constrained('academic_periods')->nullOnDelete();
            $table->string('last_classroom_name', 40)->nullable();
            $table->string('category', 20)->index();
            $table->date('mutation_date');
            $table->string('reason', 255)->nullable();
            $table->string('destination_school', 150)->nullable();
            $table->string('letter_number', 80)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_mutations');
        Schema::dropIfExists('student_transfers');
        Schema::dropIfExists('student_enrollments');
        Schema::dropIfExists('students');
    }
};
