<?php

namespace App\Providers;

use App\Models\User;
use App\Modules\Academic\Models\AcademicPeriod;
use App\Modules\Academic\Models\Classroom;
use App\Modules\Academic\Models\SchoolProfile;
use App\Modules\Academic\Models\TeachingAssignment;
use App\Modules\AccessControl\Actions\RecordActivityAction;
use App\Modules\AccessControl\Actions\ResolveWorkspaceModeAction;
use App\Modules\AccessControl\Policies\UserPolicy;
use App\Modules\AccessControl\Queries\SidebarNavigationQuery;
use App\Modules\Grading\Policies\TeachingAssignmentPolicy;
use App\Modules\Homeroom\Policies\ClassroomPolicy;
use App\Modules\Students\Models\Student;
use App\Modules\Students\Policies\StudentPolicy;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Blade::anonymousComponentPath(resource_path('views/layouts'), 'layouts');

        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Student::class, StudentPolicy::class);
        Gate::policy(TeachingAssignment::class, TeachingAssignmentPolicy::class);
        Gate::policy(Classroom::class, ClassroomPolicy::class);

        Gate::after(function (User $user, string $ability, ?bool $result): ?bool {
            if ($result !== null) {
                return $result;
            }

            return $user->hasPermission($ability) ? true : null;
        });

        Event::listen(Login::class, static function (Login $event): void {
            $user = $event->user;
            if (! $user instanceof User || ! Schema::hasTable('activity_logs')) {
                return;
            }

            $user->loadMissing('roles:id,name');
            $level = $user->roles->pluck('name')->implode(', ') ?: 'Pengguna';

            app(RecordActivityAction::class)->execute(
                $user,
                $user->name,
                $level,
                'Masuk ke dalam aplikasi',
            );
        });

        Event::listen(Failed::class, static function (Failed $event): void {
            if (! Schema::hasTable('activity_logs')) {
                return;
            }

            $identifier = (string) ($event->credentials['email'] ?? $event->credentials['login'] ?? 'Tidak dikenal');
            $ip = request()->ip() ?? '-';

            app(RecordActivityAction::class)->execute(
                $event->user instanceof User ? $event->user : null,
                'Percobaan masuk '.$identifier,
                '—',
                'Gagal masuk dari IP '.$ip,
                'Gagal',
            );
        });

        View::composer('*', function ($view): void {
            if (! $view->offsetExists('schoolBrand')) {
                $schoolBrand = Schema::hasTable('school_profiles')
                    ? SchoolProfile::current()
                    : new SchoolProfile(array_merge(
                        ['name' => 'Lembaga Pendidikan'],
                        SchoolProfile::defaultPrintSettings(),
                    ));
                $view->with('schoolBrand', $schoolBrand);
            }

            $normalizedPath = str_replace('\\', '/', $view->getPath());
            if (! str_ends_with($normalizedPath, '/resources/views/layouts/app.blade.php')) {
                return;
            }

            $user = Auth::user();
            $preferredMode = request()->hasSession() ? request()->session()->get('workspace_mode') : null;

            $workspaceContext = $user instanceof User
                ? app(ResolveWorkspaceModeAction::class)->execute($user, is_string($preferredMode) ? $preferredMode : null)
                : ['mode' => 'monitoring', 'canAdmin' => false, 'canGuru' => false, 'canSwitch' => false];

            $activePeriodLabel = Schema::hasTable('academic_periods')
                ? (AcademicPeriod::active()?->label() ?? 'Belum dikonfigurasi')
                : 'Belum dikonfigurasi';

            $view->with('workspaceContext', $workspaceContext);
            $view->with('activePeriodLabel', $activePeriodLabel);
            $view->with('teacherSidebar', app(SidebarNavigationQuery::class)->forTeacherSidebar(
                $user instanceof User ? $user : null,
            ));
        });
    }
}
