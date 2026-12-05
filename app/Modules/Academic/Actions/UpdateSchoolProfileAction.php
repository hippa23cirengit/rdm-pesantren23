<?php

namespace App\Modules\Academic\Actions;

use App\Modules\Academic\Models\SchoolProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateSchoolProfileAction
{
    /**
     * Simpan atau perbarui profil dan branding white-label lembaga.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data, ?UploadedFile $appLogoFile = null): SchoolProfile
    {
        $profile = SchoolProfile::query()->first();

        $attributes = [
            'name' => $data['name'],
            'nsm' => self::nullableTrim($data['nsm'] ?? null),
            'npsn' => self::nullableTrim($data['npsn'] ?? null),
            'mudir' => self::nullableTrim($data['mudir'] ?? null),
            'mudir_nip' => self::nullableTrim($data['mudir_nip'] ?? null),
            'curriculum_head' => self::nullableTrim($data['curriculum_head'] ?? null),
            'address' => self::nullableTrim($data['address'] ?? null),
            'phone' => self::nullableTrim($data['phone'] ?? null),
            'app_name' => self::nullableTrim($data['app_name'] ?? null),
            'app_tagline' => self::nullableTrim($data['app_tagline'] ?? null),
            'login_help_text' => self::nullableTrim($data['login_help_text'] ?? null),
            'school_type' => $data['school_type'] ?? ($profile?->school_type ?? 'mts'),
            'institution_label' => self::nullableTrim($data['institution_label'] ?? null) ?? ($profile?->institution_label ?? 'Madrasah'),
            'student_label' => self::nullableTrim($data['student_label'] ?? null) ?? ($profile?->student_label ?? 'Santri'),
            'headmaster_title' => self::nullableTrim($data['headmaster_title'] ?? null) ?? ($profile?->headmaster_title ?? 'Kepala Madrasah'),
            'default_user_password' => self::nullableTrim($data['default_user_password'] ?? null),
        ];

        $currentLogoPath = $profile?->app_logo_path;
        if ((bool) ($data['remove_app_logo'] ?? false)) {
            $this->deleteStoredLogo($currentLogoPath);
            $attributes['app_logo_path'] = null;
        } elseif ($appLogoFile !== null) {
            $newLogoPath = Storage::disk('public')->putFile('app-logos', $appLogoFile);
            if ($currentLogoPath !== null && $currentLogoPath !== $newLogoPath) {
                $this->deleteStoredLogo($currentLogoPath);
            }
            $attributes['app_logo_path'] = $newLogoPath ?: null;
        }

        if ($profile === null) {
            $attributes['setup_completed_at'] = now();

            return SchoolProfile::query()->create(array_merge(
                SchoolProfile::defaultPrintSettings($attributes['school_type']),
                $attributes,
            ));
        }

        if ($profile->setup_completed_at === null) {
            $attributes['setup_completed_at'] = now();
        }

        $profile->update($attributes);

        return $profile;
    }

    private function deleteStoredLogo(?string $path): void
    {
        if (is_string($path) && $path !== '' && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private static function nullableTrim(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
