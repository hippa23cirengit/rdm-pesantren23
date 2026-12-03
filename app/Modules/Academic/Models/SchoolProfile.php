<?php

namespace App\Modules\Academic\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'nsm', 'npsn', 'mudir', 'mudir_nip', 'curriculum_head', 'address', 'phone'])]
class SchoolProfile extends Model
{
    /**
     * Ambil profil lembaga tunggal atau inisialisasi objek default tanpa menyimpannya.
     */
    public static function current(): self
    {
        return self::query()->first() ?? new self([
            'name' => 'MTs Persis 23 Cirengit',
        ]);
    }
}
