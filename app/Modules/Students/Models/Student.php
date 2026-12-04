<?php

namespace App\Modules\Students\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nis',
    'nisn',
    'name',
    'gender',
    'birth_place',
    'birth_date',
    'religion',
    'family_status',
    'birth_order',
    'phone',
    'address',
    'origin_school',
    'accepted_date',
    'accepted_grade',
    'father_name',
    'mother_name',
    'father_job',
    'mother_job',
    'parent_address',
    'guardian_name',
    'guardian_job',
    'guardian_address',
    'status',
])]
class Student extends Model
{
    /**
     * @return list<string>
     */
    public static function religionOptions(): array
    {
        return ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
    }

    /**
     * @return list<string>
     */
    public static function familyStatusOptions(): array
    {
        return ['Anak Kandung', 'Anak Tiri', 'Anak Angkat'];
    }

    /**
     * @return list<string>
     */
    public static function jobOptions(): array
    {
        return [
            'Tidak Bekerja',
            'Ibu Rumah Tangga',
            'PNS / TNI / Polri',
            'Guru / Dosen / Ustadz',
            'Karyawan Swasta',
            'Wiraswasta / Pedagang',
            'Petani / Pekebun',
            'Buruh (Tani/Pabrik/Bangunan)',
            'Nelayan',
            'Pensiunan',
            'Lainnya',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'accepted_date' => 'date',
            'birth_order' => 'integer',
        ];
    }

    /**
     * Pastikan nilai kosong NIS disimpan sebagai null agar unique constraint tidak bertabrakan.
     *
     * @return Attribute<?string, ?string>
     */
    protected function nis(): Attribute
    {
        return Attribute::make(
            set: static function (?string $value): ?string {
                if ($value === null) {
                    return null;
                }
                $trimmed = trim($value);

                return $trimmed === '' ? null : $trimmed;
            },
        );
    }

    /**
     * @return Attribute<?string, ?string>
     */
    protected function nisn(): Attribute
    {
        return Attribute::make(
            set: static function (?string $value): ?string {
                if ($value === null) {
                    return null;
                }
                $trimmed = trim($value);

                return $trimmed === '' ? null : $trimmed;
            },
        );
    }

    /**
     * @return HasMany<StudentEnrollment, $this>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    /**
     * @return HasMany<StudentMutation, $this>
     */
    public function mutations(): HasMany
    {
        return $this->hasMany(StudentMutation::class);
    }

    public function birthLabel(): string
    {
        $place = trim((string) $this->birth_place);
        $date = $this->birth_date?->format('d/m/Y') ?? '';

        return trim($place.($place !== '' && $date !== '' ? ', ' : '').$date) ?: '—';
    }
}
