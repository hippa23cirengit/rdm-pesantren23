<?php

namespace App\Modules\AccessControl\Queries;

class SidebarNavigationQuery
{
    /**
     * Data navigasi contoh untuk akun guru pengampu dan tugas tambahan.
     *
     * @return array<string, mixed>
     */
    public function forTeacherSidebar(): array
    {
        return [
            'subjects' => [
                [
                    'code' => 'fqh',
                    'name' => 'Fiqih',
                    'classes' => [
                        ['name' => 'VII A', 'submitted' => false],
                        ['name' => 'VII B', 'submitted' => false],
                        ['name' => 'VIII A', 'submitted' => true],
                        ['name' => 'VIII B', 'submitted' => false],
                        ['name' => 'IX A', 'submitted' => true],
                        ['name' => 'IX B', 'submitted' => false],
                    ],
                ],
                [
                    'code' => 'aqd',
                    'name' => 'Aqidah Akhlaq',
                    'classes' => [
                        ['name' => 'VII A', 'submitted' => true],
                        ['name' => 'VII B', 'submitted' => false],
                    ],
                ],
            ],
            'extracurriculars' => [
                ['slug' => 'pramuka', 'name' => 'Pramuka'],
            ],
            'homeroom_classroom' => 'VII A',
        ];
    }
}
