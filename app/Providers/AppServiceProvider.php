<?php

namespace App\Providers;

use App\Models\User;
use App\Modules\AccessControl\Policies\UserPolicy;
use App\Modules\AccessControl\Queries\SidebarNavigationQuery;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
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
        Blade::anonymousComponentPath(resource_path('views/layouts'), 'layouts');

        Gate::policy(User::class, UserPolicy::class);

        Gate::after(function (User $user, string $ability, ?bool $result): ?bool {
            if ($result !== null) {
                return $result;
            }

            return $user->hasPermission($ability) ? true : null;
        });

        View::composer('*', function ($view): void {
            $normalizedPath = str_replace('\\', '/', $view->getPath());
            if (str_ends_with($normalizedPath, '/resources/views/layouts/app.blade.php')) {
                $view->with('teacherSidebar', app(SidebarNavigationQuery::class)->forTeacherSidebar());
            }
        });
    }
}
