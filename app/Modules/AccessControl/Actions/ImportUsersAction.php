<?php

namespace App\Modules\AccessControl\Actions;

use App\Models\User;
use App\Shared\Support\XlsxWorkbook;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ImportUsersAction
{
    public function __construct(private readonly RecordActivityAction $activity) {}

    /**
     * Impor akun guru/staf secara massal dari file Excel/CSV tanpa menimpa peran yang sudah ada.
     *
     * @return array{created: int, updated: int}
     */
    public function execute(string $filePath, ?string $extension, ?User $actor = null): array
    {
        $rows = XlsxWorkbook::readRows($filePath, $extension);
        $headerIdx = XlsxWorkbook::detectHeaderRowIndex($rows, ['Nama Lengkap', 'Alamat Email']);

        if ($headerIdx === null) {
            throw ValidationException::withMessages([
                'excel_file' => 'Header template tidak dikenali. Pastikan menggunakan template Excel resmi Data Guru & Akun.',
            ]);
        }

        $dataRows = array_slice($rows, $headerIdx + 1);
        $parsedRows = [];

        foreach ($dataRows as $offset => $row) {
            $rowNumber = $headerIdx + $offset + 2;
            $name = trim((string) ($row[0] ?? ''));
            $email = Str::lower(trim((string) ($row[1] ?? '')));
            $nuptk = trim((string) ($row[2] ?? '')) ?: null;
            $nik = trim((string) ($row[3] ?? '')) ?: null;
            $activeRaw = Str::upper(trim((string) ($row[4] ?? 'YA')));

            if ($name === '' && $email === '' && $nuptk === null && $nik === null) {
                continue;
            }

            if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw ValidationException::withMessages([
                    'excel_file' => "Baris {$rowNumber}: Nama Lengkap dan Alamat Email yang valid wajib diisi.",
                ]);
            }

            $parsedRows[] = [
                'name' => $name,
                'email' => $email,
                'nuptk' => $nuptk,
                'nik' => $nik,
                'is_active' => ! in_array($activeRaw, ['TIDAK', 'NONAKTIF', '0', 'NO', 'FALSE'], true),
            ];
        }

        if ($parsedRows === []) {
            throw ValidationException::withMessages([
                'excel_file' => 'Tidak ada baris data pengguna yang diisi di dalam file Excel.',
            ]);
        }

        $stats = DB::transaction(function () use ($parsedRows): array {
            $created = 0;
            $updated = 0;
            $defaultHash = Hash::make(User::DEFAULT_PASSWORD);

            foreach ($parsedRows as $item) {
                $existing = User::query()
                    ->where('email', $item['email'])
                    ->when($item['nuptk'] !== null, static fn ($q) => $q->orWhere('nuptk', $item['nuptk']))
                    ->first();

                if ($existing === null) {
                    if ($item['nuptk'] === User::SUPERADMIN_NUPTK || $item['email'] === User::SUPERADMIN_EMAIL) {
                        continue;
                    }

                    User::query()->create([
                        'name' => $item['name'],
                        'email' => $item['email'],
                        'nuptk' => $item['nuptk'],
                        'nik' => $item['nik'],
                        'password' => $defaultHash,
                        'is_active' => $item['is_active'],
                    ]);
                    $created++;
                } elseif ($existing->isLockedSuperAdmin()) {
                    $existing->update([
                        'name' => $item['name'],
                    ]);
                    $updated++;
                } else {
                    $existing->update([
                        'name' => $item['name'],
                        'nuptk' => $item['nuptk'],
                        'nik' => $item['nik'],
                        'is_active' => $item['is_active'],
                    ]);
                    $updated++;
                }
            }

            return ['created' => $created, 'updated' => $updated];
        });

        $this->activity->execute(
            $actor,
            $actor?->name ?? 'Administrator',
            'Proktor',
            "Mengimpor akun guru/staf via Excel ({$stats['created']} baru, {$stats['updated']} diperbarui)",
        );

        return $stats;
    }
}
