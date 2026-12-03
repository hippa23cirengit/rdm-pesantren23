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
        Schema::create('sumatif_assessments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('teaching_assignment_id')->constrained('teaching_assignments')->cascadeOnDelete();
            $table->string('title', 120);
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('sumatif_scores', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sumatif_assessment_id')->constrained('sumatif_assessments')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->unsignedSmallInteger('score')->nullable();
            $table->timestamps();

            $table->unique(['sumatif_assessment_id', 'student_id']);
        });

        Schema::create('term_exam_scores', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('teaching_assignment_id')->constrained('teaching_assignments')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->unsignedSmallInteger('pts_score')->nullable();
            $table->unsignedSmallInteger('pas_score')->nullable();
            $table->timestamps();

            $table->unique(['teaching_assignment_id', 'student_id']);
        });

        Schema::create('final_grades', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('teaching_assignment_id')->constrained('teaching_assignments')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->unsignedSmallInteger('rph')->nullable();
            $table->unsignedSmallInteger('pts')->nullable();
            $table->unsignedSmallInteger('pas')->nullable();
            $table->unsignedSmallInteger('hpa')->nullable();
            $table->string('predicate', 4)->nullable();
            $table->boolean('is_passed')->default(false);
            $table->timestamps();

            $table->unique(['teaching_assignment_id', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('final_grades');
        Schema::dropIfExists('term_exam_scores');
        Schema::dropIfExists('sumatif_scores');
        Schema::dropIfExists('sumatif_assessments');
    }
};
