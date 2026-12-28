<?php

namespace App\Providers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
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
        Gate::before(function (User $user, string $ability) {
            if ($user->isSuperAdmin()) {
                return true;
            }

            return null;
        });

        if (! $this->app->runningInConsole() && Schema::hasTable('permissions')) {
            Permission::query()->pluck('slug')->each(function (string $slug) {
                Gate::define($slug, fn (User $user) => $user->hasPermission($slug));
            });
        } else {
            Gate::after(function (User $user, string $ability, ?bool $result) {
                if ($result === null && str_contains($ability, '.')) {
                    return $user->hasPermission($ability);
                }

                return $result;
            });
        }
    }
}
