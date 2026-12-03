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
        Schema::create('extracurriculars', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120)->unique();
            $table->foreignId('coordinator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('schedule', 120)->nullable();
            $table->timestamps();
        });

        Schema::create('student_extracurriculars', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->foreignId('extracurricular_id')->constrained('extracurriculars')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->unsignedSmallInteger('score')->nullable();
            $table->string('predicate', 40)->nullable();
            $table->string('note', 255)->nullable();
            $table->timestamps();

            $table->unique(['academic_period_id', 'extracurricular_id', 'student_id'], 'student_ekskul_unique');
        });

        Schema::create('student_attendances', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->unsignedSmallInteger('sick')->default(0);
            $table->unsignedSmallInteger('permission')->default(0);
            $table->unsignedSmallInteger('absent')->default(0);
            $table->timestamps();

            $table->unique(['academic_period_id', 'student_id']);
        });

        Schema::create('student_personalities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->unsignedSmallInteger('ibadah')->default(80);
            $table->unsignedSmallInteger('akhlaq')->default(80);
            $table->unsignedSmallInteger('kerajinan')->default(80);
            $table->unsignedSmallInteger('kedisiplinan')->default(80);
            $table->unsignedSmallInteger('kerapihan')->default(80);
            $table->unsignedSmallInteger('kebersihan')->default(80);
            $table->timestamps();

            $table->unique(['academic_period_id', 'student_id']);
        });

        Schema::create('student_achievements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('type', 40);
            $table->string('title', 255);
            $table->string('year', 10);
            $table->timestamps();
        });

        Schema::create('student_homeroom_notes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->text('note')->nullable();
            $table->string('promotion_status', 20)->default('auto');
            $table->timestamps();

            $table->unique(['academic_period_id', 'student_id']);
        });

        Schema::create('activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_label', 150);
            $table->string('level', 40)->default('—');
            $table->string('description', 255);
            $table->string('status', 20)->default('Berhasil');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('student_homeroom_notes');
        Schema::dropIfExists('student_achievements');
        Schema::dropIfExists('student_personalities');
        Schema::dropIfExists('student_attendances');
        Schema::dropIfExists('student_extracurriculars');
        Schema::dropIfExists('extracurriculars');
    }
};
