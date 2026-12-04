<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\Curriculum;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaveCurriculumAction
{
    /**
     * Tambah atau perbarui master kurikulum madrasah.
     *
     * @param  array{code: string, name: string, is_default?: bool}  $data
     */
    public function execute(array $data, ?Curriculum $curriculum = null): Curriculum
    {
        return DB::transaction(function () use ($data, $curriculum): Curriculum {
            $payload = [
                'code' => Str::upper(trim($data['code'])),
                'name' => trim($data['name']),
                'is_default' => (bool) ($data['is_default'] ?? false),
            ];

            if (! $payload['is_default'] && Curriculum::query()->count() === 0) {
                $payload['is_default'] = true;
            }

            if ($curriculum === null) {
                $record = Curriculum::query()->create($payload);
            } else {
                if (! $payload['is_default'] && $curriculum->is_default && ! Curriculum::query()->whereKeyNot($curriculum->id)->where('is_default', true)->exists()) {
                    $payload['is_default'] = true;
                }

                $curriculum->update($payload);
                $record = $curriculum->fresh() ?? $curriculum;
            }

            if ($record->is_default) {
                Curriculum::query()->whereKeyNot($record->id)->update(['is_default' => false]);
            }

            return $record;
        });
    }
}
