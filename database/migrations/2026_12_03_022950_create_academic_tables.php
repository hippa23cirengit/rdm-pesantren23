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
        Schema::create('school_profiles', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('nsm', 30)->nullable();
            $table->string('npsn', 30)->nullable();
            $table->string('mudir', 120)->nullable();
            $table->string('curriculum_head', 120)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('phone', 40)->nullable();
            $table->timestamps();
        });

        Schema::create('academic_periods', function (Blueprint $table): void {
            $table->id();
            $table->string('academic_year', 20);
            $table->string('semester', 10);
            $table->boolean('is_active')->default(false)->index();
            $table->string('report_place', 100)->default('Kabupaten Bandung');
            $table->date('report_date')->nullable();
            $table->string('watermark_text', 120)->nullable();
            $table->boolean('show_watermark')->default(false);
            $table->unsignedTinyInteger('top_rank_limit')->default(5);
            $table->unsignedTinyInteger('default_weight_nh')->default(70);
            $table->unsignedTinyInteger('default_weight_pts')->default(0);
            $table->unsignedTinyInteger('default_weight_pas')->default(30);
            $table->unsignedTinyInteger('min_attendance_percent')->default(80);
            $table->unsignedTinyInteger('max_unfinished_subjects')->default(2);
            $table->unsignedTinyInteger('min_attitude_score')->default(70);
            $table->timestamps();

            $table->unique(['academic_year', 'semester']);
        });

        Schema::create('subject_groups', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120)->unique();
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('subjects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('subject_group_id')->constrained('subject_groups')->restrictOnDelete();
            $table->string('code', 30)->unique();
            $table->string('name', 120);
            $table->string('grade_level', 10)->index();
            $table->unsignedTinyInteger('kkm')->default(75);
            $table->timestamps();
        });

        Schema::create('classrooms', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->string('grade_level', 10)->index();
            $table->string('name', 40);
            $table->foreignId('homeroom_teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['academic_period_id', 'name']);
        });

        Schema::create('teaching_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_period_id')->constrained('academic_periods')->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('weekly_hours')->default(2);
            $table->unsignedTinyInteger('weight_nh')->default(3);
            $table->unsignedTinyInteger('weight_pts')->default(0);
            $table->unsignedTinyInteger('weight_pas')->default(1);
            $table->string('status', 20)->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->unique(['classroom_id', 'subject_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teaching_assignments');
        Schema::dropIfExists('classrooms');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('subject_groups');
        Schema::dropIfExists('academic_periods');
        Schema::dropIfExists('school_profiles');
    }
};
