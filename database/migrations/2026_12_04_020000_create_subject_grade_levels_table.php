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
        Schema::create('subject_grade_levels', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->string('grade_level', 10)->index();
            $table->unsignedTinyInteger('kkm')->default(75);
            $table->timestamps();

            $table->unique(['subject_id', 'grade_level']);
        });

        $now = now();
        $subjects = DB::table('subjects')->orderBy('id')->get();

        // Kelompokkan mapel eksisting yang identik (kurikulum + kelompok + nama) agar tergabung menjadi 1 master mapel.
        $grouped = $subjects->groupBy(static fn (object $row): string => implode('|', [
            (string) ($row->curriculum_id ?? 0),
            (string) $row->subject_group_id,
            mb_strtolower(trim((string) $row->name)),
        ]));

        foreach ($grouped as $groupRows) {
            $gradeOrder = ['VII' => 1, 'VIII' => 2, 'IX' => 3];
            $sorted = $groupRows->sortBy(static fn (object $row): int => $gradeOrder[(string) $row->grade_level] ?? 99)->values();

            $distinctGrades = $sorted->pluck('grade_level')->unique()->count();
            if ($sorted->count() > 1 && $distinctGrades === $sorted->count()) {
                $canonical = $sorted->first();
                $baseCode = trim((string) preg_replace('/[-_ ]?(?:7|8|9|VII|VIII|IX)$/i', '', (string) $canonical->code));

                if ($baseCode !== '' && $baseCode !== (string) $canonical->code) {
                    $codeTaken = DB::table('subjects')
                        ->where('curriculum_id', $canonical->curriculum_id)
                        ->where('code', $baseCode)
                        ->whereNotIn('id', $sorted->pluck('id')->all())
                        ->exists();

                    if (! $codeTaken) {
                        DB::table('subjects')
                            ->where('id', $canonical->id)
                            ->update(['code' => $baseCode, 'updated_at' => $now]);
                    }
                }

                foreach ($sorted as $row) {
                    DB::table('subject_grade_levels')->insert([
                        'subject_id' => $canonical->id,
                        'grade_level' => (string) $row->grade_level,
                        'kkm' => (int) $row->kkm,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    if ($row->id !== $canonical->id) {
                        $assignments = DB::table('teaching_assignments')->where('subject_id', $row->id)->get();
                        foreach ($assignments as $assignment) {
                            $conflict = DB::table('teaching_assignments')
                                ->where('classroom_id', $assignment->classroom_id)
                                ->where('subject_id', $canonical->id)
                                ->exists();

                            if (! $conflict) {
                                DB::table('teaching_assignments')
                                    ->where('id', $assignment->id)
                                    ->update(['subject_id' => $canonical->id, 'updated_at' => $now]);
                            }
                        }

                        DB::table('subjects')->where('id', $row->id)->delete();
                    }
                }

                continue;
            }

            foreach ($sorted as $row) {
                DB::table('subject_grade_levels')->insert([
                    'subject_id' => $row->id,
                    'grade_level' => (string) $row->grade_level,
                    'kkm' => (int) $row->kkm,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Kolom grade_level & kkm tetap dipertahankan sementara hingga PR fitur #30 selesai membersihkan seluruh referensi lama.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subject_grade_levels');
    }
};
