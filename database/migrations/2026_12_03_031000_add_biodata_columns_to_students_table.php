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
        Schema::table('students', function (Blueprint $table): void {
            $table->string('religion', 30)->default('Islam')->after('birth_date');
            $table->string('family_status', 40)->nullable()->after('religion');
            $table->unsignedTinyInteger('birth_order')->nullable()->after('family_status');
            $table->string('phone', 30)->nullable()->after('birth_order');
            $table->date('accepted_date')->nullable()->after('origin_school');
            $table->string('accepted_grade', 20)->nullable()->after('accepted_date');
            $table->string('father_job', 80)->nullable()->after('mother_name');
            $table->string('mother_job', 80)->nullable()->after('father_job');
            $table->string('parent_address', 255)->nullable()->after('mother_job');
            $table->string('guardian_job', 80)->nullable()->after('guardian_name');
            $table->string('guardian_address', 255)->nullable()->after('guardian_job');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table): void {
            $table->dropColumn([
                'religion',
                'family_status',
                'birth_order',
                'phone',
                'accepted_date',
                'accepted_grade',
                'father_job',
                'mother_job',
                'parent_address',
                'guardian_job',
                'guardian_address',
            ]);
        });
    }
};
