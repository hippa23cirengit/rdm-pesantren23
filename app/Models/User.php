<?php

namespace App\Models;

use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\AccessControl\Models\Role;
use App\Modules\AccessControl\Notifications\ResetPasswordNotification;
use App\Modules\Homeroom\Models\Extracurricular;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;

#[Fillable(['name', 'nuptk', 'nik', 'email', 'password', 'encrypted_password', 'is_active', 'is_system_superadmin'])]
#[Hidden(['password', 'encrypted_password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const DEFAULT_PASSWORD = 'Rdm@123456';

    public const SUPERADMIN_NUPTK = '121232040168';

    public const SUPERADMIN_EMAIL = 'adminrapordigitalmts@ppi23.com';

    /**
     * Cache daftar slug izin per instance selama satu siklus request.
     *
     * @var list<string>|null
     */
    protected ?array $cachedPermissionSlugs = null;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'encrypted_password' => 'encrypted',
            'is_active' => 'boolean',
            'is_system_superadmin' => 'boolean',
        ];
    }

    /**
     * Pastikan nilai kosong NUPTK disimpan sebagai null agar unik tidak bertabrakan.
     *
     * @return Attribute<?string, ?string>
     */
    protected function nuptk(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => self::normalizeIdentity($value),
        );
    }

    /**
     * Pastikan nilai kosong NIK disimpan sebagai null agar unik tidak bertabrakan.
     *
     * @return Attribute<?string, ?string>
     */
    protected function nik(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value): ?string => self::normalizeIdentity($value),
        );
    }

    /**
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    /**
     * Periksa apakah pengguna memiliki izin granular tertentu melalui perannya.
     */
    public function hasPermission(string $permissionSlug): bool
    {
        return in_array($permissionSlug, $this->permissionSlugs(), true);
    }

    /**
     * Ambil daftar slug izin unik yang dimiliki pengguna.
     *
     * @return list<string>
     */
    public function permissionSlugs(): array
    {
        if (! $this->is_active) {
            return [];
        }

        if ($this->cachedPermissionSlugs !== null) {
            return $this->cachedPermissionSlugs;
        }

        $roles = $this->roles()
            ->with('permissions:id,slug')
            ->get();

        $slugs = $roles
            ->flatMap(fn (Role $role) => $role->permissions->pluck('slug'));

        if ($roles->contains('slug', 'mudir')
            || $slugs->contains('academic.settings.manage')
            || $slugs->contains('access_control.users.manage')
            || ($slugs->contains('report_cards.ledger.view')
                && ! $slugs->contains('homeroom.attendance.manage')
                && ! $slugs->contains('homeroom.notes.edit')
                && ! $slugs->contains('report_cards.pdf.export'))) {
            $slugs->push('report_cards.ledger.view_all');
        }

        if (Schema::hasTable('extracurriculars') && Extracurricular::query()->where('coordinator_id', $this->id)->exists()) {
            $slugs->push('homeroom.extracurricular.manage');
        }

        $this->cachedPermissionSlugs = $slugs
            ->unique()
            ->values()
            ->all();

        return $this->cachedPermissionSlugs;
    }

    /**
     * Bersihkan cache izin di memori setelah perubahan role pengguna.
     */
    public function flushPermissionCache(): void
    {
        $this->cachedPermissionSlugs = null;
    }

    /**
     * Ambil kata sandi bawaan aktif dari profil lembaga atau gunakan sandi standar netral.
     */
    public static function resolvedDefaultPassword(): string
    {
        if (Schema::hasTable('school_profiles')) {
            $configured = SchoolProfile::query()->value('default_user_password');
            if (is_string($configured) && trim($configured) !== '') {
                return trim($configured);
            }
        }

        return self::DEFAULT_PASSWORD;
    }

    /**
     * Tentukan apakah akun ini merupakan Super Admin Utama sistem yang dikunci.
     */
    public function isLockedSuperAdmin(): bool
    {
        if ((bool) $this->is_system_superadmin) {
            return true;
        }

        if ($this->relationLoaded('roles')) {
            $firstRole = $this->roles->first();
            if ($firstRole === null || array_key_exists('slug', $firstRole->getAttributes())) {
                return $this->roles->contains('slug', 'superadmin');
            }
        }

        return $this->roles()->where('slug', 'superadmin')->exists();
    }

    /**
     * Saring akun aktif personal (bukan akun sistem Super Admin) yang boleh diberi tugas akademik.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeAssignableAsTeacher(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where('is_system_superadmin', false)
            ->whereDoesntHave('roles', static function (Builder $roleQuery): void {
                $roleQuery->where('slug', 'superadmin');
            });
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    private static function normalizeIdentity(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
