<?php

namespace App\Modules\ReportCards\Support;

use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\SchoolProfile;
use Illuminate\Support\Collection;

class PdfDocumentTitle
{
    /**
     * Susun judul dokumen PDF agar nama file default saat Save as PDF browser sesuai nama siswa atau kelas.
     *
     * @param  Collection<int, array<string, mixed>>|null  $packets
     */
    public static function resolve(
        string $documentType,
        ?Collection $packets = null,
        ?Classroom $classroom = null,
        ?SchoolProfile $school = null,
        ?AcademicPeriod $period = null,
    ): string {
        $parts = [self::sanitize($documentType)];

        if ($packets !== null && $packets->count() === 1) {
            $studentName = data_get($packets->first(), 'student.name');
            if (is_string($studentName) && trim($studentName) !== '') {
                $parts[] = self::sanitize($studentName);
            }
        }

        $scopeLabel = $classroom?->name ?? $school?->name;
        if (is_string($scopeLabel) && trim($scopeLabel) !== '') {
            $parts[] = self::sanitize($scopeLabel);
        }

        if ($period !== null) {
            $year = str_replace('/', '-', (string) $period->academic_year);
            $semester = ucfirst((string) $period->semester);
            $periodLabel = trim("{$year} {$semester}");
            if ($periodLabel !== '') {
                $parts[] = self::sanitize($periodLabel);
            }
        }

        return implode(' - ', array_filter($parts, static fn (string $part): bool => $part !== ''));
    }

    /**
     * Bersihkan karakter yang tidak aman untuk nama file lintas sistem operasi.
     */
    private static function sanitize(string $value): string
    {
        $cleaned = preg_replace('/[\\\\\/:*?"<>|]+/', ' ', $value) ?? $value;

        return trim((string) (preg_replace('/\s+/', ' ', $cleaned) ?? $cleaned));
    }
}
