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
        if (Schema::hasColumn('subjects', 'grade_level')) {
            Schema::table('subjects', function (Blueprint $table): void {
                $table->dropIndex(['grade_level']);
                $table->dropColumn('grade_level');
            });
        }

        if (Schema::hasColumn('subjects', 'kkm')) {
            Schema::table('subjects', function (Blueprint $table): void {
                $table->dropColumn('kkm');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('subjects', 'grade_level')) {
            Schema::table('subjects', function (Blueprint $table): void {
                $table->string('grade_level', 10)->default('VII')->index()->after('name');
            });
        }

        if (! Schema::hasColumn('subjects', 'kkm')) {
            Schema::table('subjects', function (Blueprint $table): void {
                $table->unsignedTinyInteger('kkm')->default(75)->after('grade_level');
            });
        }

        if (Schema::hasTable('subject_grade_levels')) {
            $firstGrades = DB::table('subject_grade_levels')
                ->orderBy('id')
                ->get()
                ->groupBy('subject_id');

            foreach ($firstGrades as $subjectId => $items) {
                $first = $items->first();
                if ($first !== null) {
                    DB::table('subjects')
                        ->where('id', $subjectId)
                        ->update([
                            'grade_level' => (string) $first->grade_level,
                            'kkm' => (int) $first->kkm,
                        ]);
                }
            }
        }
    }
};
