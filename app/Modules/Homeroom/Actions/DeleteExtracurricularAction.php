<?php

namespace App\Modules\Homeroom\Actions;

use App\Modules\Homeroom\Models\Extracurricular;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeleteExtracurricularAction
{
    public function __construct(
        private readonly SaveExtracurricularAction $saveExtracurricular,
    ) {}

    /**
     * Hapus ekstrakurikuler yang belum memiliki catatan peserta/nilai santri.
     */
    public function execute(Extracurricular $extracurricular): void
    {
        if ($extracurricular->records()->exists()) {
            throw ValidationException::withMessages([
                'extracurricular' => 'Ekstrakurikuler "'.$extracurricular->name.'" sudah memiliki data peserta atau nilai santri sehingga tidak dapat dihapus.',
            ]);
        }

        DB::transaction(function () use ($extracurricular): void {
            $extracurricular->delete();
            $this->saveExtracurricular->syncCoordinatorRoles();
        });
    }
}
