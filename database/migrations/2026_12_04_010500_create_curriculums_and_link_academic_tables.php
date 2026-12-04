<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('curriculums', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 120)->unique();
            $table->boolean('is_default')->default(false)->index();
            $table->timestamps();
        });

        $now = now();
        $defaultCurriculumId = DB::table('curriculums')->insertGetId([
            'code' => 'KURMED',
            'name' => 'Kurikulum Merdeka',
            'is_default' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Schema::table('subject_groups', function (Blueprint $table): void {
            $table->foreignId('curriculum_id')->nullable()->after('id')->constrained('curriculums')->restrictOnDelete();
            $table->dropUnique(['name']);
            $table->unique(['curriculum_id', 'name']);
        });

        DB::table('subject_groups')->whereNull('curriculum_id')->update(['curriculum_id' => $defaultCurriculumId]);

        Schema::table('subjects', function (Blueprint $table): void {
            $table->foreignId('curriculum_id')->nullable()->after('id')->constrained('curriculums')->restrictOnDelete();
            $table->dropUnique(['code']);
            $table->unique(['curriculum_id', 'code']);
        });

        DB::table('subjects')->whereNull('curriculum_id')->update(['curriculum_id' => $defaultCurriculumId]);

        Schema::table('classrooms', function (Blueprint $table): void {
            $table->foreignId('curriculum_id')->nullable()->after('academic_period_id')->constrained('curriculums')->restrictOnDelete();
        });

        DB::table('classrooms')->whereNull('curriculum_id')->update(['curriculum_id' => $defaultCurriculumId]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('classrooms', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('curriculum_id');
        });

        Schema::table('subjects', function (Blueprint $table): void {
            $table->dropUnique(['curriculum_id', 'code']);
            $table->dropConstrainedForeignId('curriculum_id');
            $table->unique('code');
        });

        Schema::table('subject_groups', function (Blueprint $table): void {
            $table->dropUnique(['curriculum_id', 'name']);
            $table->dropConstrainedForeignId('curriculum_id');
            $table->unique('name');
        });

        Schema::dropIfExists('curriculums');
    }
};
