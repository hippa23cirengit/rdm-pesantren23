<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\Curriculum;
use Illuminate\Validation\ValidationException;

class DeleteCurriculumAction
{
    /**
     * Hapus kurikulum apabila belum memiliki kelompok mapel, mata pelajaran, atau rombel.
     */
    public function execute(Curriculum $curriculum): void
    {
        if ($curriculum->groups()->exists() || $curriculum->subjects()->exists() || $curriculum->classrooms()->exists()) {
            throw ValidationException::withMessages([
                'curriculum' => 'Kurikulum tidak dapat dihapus karena masih digunakan oleh kelompok mapel, mata pelajaran, atau rombel.',
            ]);
        }

        if ($curriculum->is_default && Curriculum::query()->count() <= 1) {
            throw ValidationException::withMessages([
                'curriculum' => 'Minimal harus ada satu kurikulum utama pada sistem.',
            ]);
        }

        $wasDefault = $curriculum->is_default;
        $curriculum->delete();

        if ($wasDefault) {
            $fallback = Curriculum::query()->orderBy('id')->first();
            $fallback?->update(['is_default' => true]);
        }
    }
}
