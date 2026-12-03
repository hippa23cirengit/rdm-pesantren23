<?php

namespace App\Modules\Homeroom\Actions;

use App\Modules\Homeroom\Models\Extracurricular;
use App\Modules\Homeroom\Models\StudentExtracurricular;
use App\Shared\Support\TerbilangHelper;
use Illuminate\Support\Facades\DB;

class SaveExtracurricularScoresAction
{
    /**
     * Simpan nilai, predikat, dan keterangan pembina ekstrakurikuler.
     *
     * @param  array<int|string, array{score?: int|string|null, predicate?: ?string, note?: ?string}>  $records
     */
    public function execute(Extracurricular $extracurricular, array $records): void
    {
        DB::transaction(function () use ($extracurricular, $records): void {
            foreach ($records as $recordId => $payload) {
                $record = StudentExtracurricular::query()
                    ->where('id', (int) $recordId)
                    ->where('extracurricular_id', $extracurricular->id)
                    ->first();

                if ($record === null) {
                    continue;
                }

                $rawScore = $payload['score'] ?? null;
                $score = ($rawScore === null || $rawScore === '') ? null : (int) $rawScore;
                $predicate = $payload['predicate'] ?? null;

                if (($predicate === null || trim($predicate) === '') && $score !== null) {
                    $predicate = TerbilangHelper::attitudePredicate($score);
                }

                $record->update([
                    'score' => $score,
                    'predicate' => $predicate,
                    'note' => $payload['note'] ?? null,
                ]);
            }
        });
    }
}
