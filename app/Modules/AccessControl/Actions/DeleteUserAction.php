<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\Homeroom\Models\Extracurricular;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeleteUserAction
{
    public function __construct(
        private readonly RecordActivityAction $activity,
    ) {}

    /**
     * Hapus akun guru/staf salah input secara aman bila tidak terkunci dan belum memiliki penugasan akademik.
     */
    public function execute(User $target, User $actor): void
    {
        if ($target->isLockedSuperAdmin()) {
            throw ValidationException::withMessages([
                'user' => 'Akun Super Admin Tunggal berbasis NPSN sekolah tidak dapat dihapus.',
            ]);
        }

        if ($target->id === $actor->id) {
            throw ValidationException::withMessages([
                'user' => 'Anda tidak dapat menghapus akun yang sedang digunakan untuk masuk.',
            ]);
        }

        $hasAcademicDuty = Classroom::query()->where('homeroom_teacher_id', $target->id)->exists()
            || TeachingAssignment::query()->where('teacher_id', $target->id)->exists()
            || Extracurricular::query()->where('coordinator_id', $target->id)->exists();

        if ($hasAcademicDuty) {
            throw ValidationException::withMessages([
                'user' => "Akun \"{$target->name}\" tidak dapat dihapus karena masih tercatat sebagai wali kelas, guru pengampu, atau pembina ekstrakurikuler. Kosongkan penugasannya terlebih dahulu atau gunakan Nonaktifkan.",
            ]);
        }

        $name = $target->name;
        $email = $target->email;

        DB::transaction(static function () use ($target): void {
            $target->roles()->detach();
            $target->delete();
        });

        $this->activity->execute(
            $actor,
            $actor->name,
            'Admin',
            "Menghapus akun guru/staf tanpa penugasan akademik: {$name} ({$email})",
        );
    }
}
