<?php

namespace App\Providers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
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

        View::composer('components.sidebar', function ($view) {
            $khataUdharCount = 0;
            $posUdharCount = 0;

            try {
                if (Schema::hasTable('customer_transactions')) {
                    $khataUdharCount = DB::table('customer_transactions')
                        ->join('customers', 'customers.id', '=', 'customer_transactions.customer_id')
                        ->whereNull('customer_transactions.deleted_at')
                        ->whereNull('customers.deleted_at')
                        ->where('customers.is_active', true)
                        ->groupBy('customer_transactions.customer_id')
                        ->havingRaw("SUM(CASE WHEN customer_transactions.type = 'credit' THEN customer_transactions.amount ELSE -customer_transactions.amount END) < 0")
                        ->get(['customer_transactions.customer_id'])
                        ->count();
                }

                if (Schema::hasTable('pos_customer_transactions')) {
                    $posUdharCount = DB::table('pos_customer_transactions')
                        ->join('customers', 'customers.id', '=', 'pos_customer_transactions.customer_id')
                        ->whereNull('pos_customer_transactions.deleted_at')
                        ->whereNull('customers.deleted_at')
                        ->where('customers.is_active', true)
                        ->groupBy('pos_customer_transactions.customer_id')
                        ->havingRaw("SUM(CASE WHEN pos_customer_transactions.type = 'credit' THEN pos_customer_transactions.amount ELSE -pos_customer_transactions.amount END) < 0")
                        ->get(['pos_customer_transactions.customer_id'])
                        ->count();
                }
            } catch (\Throwable) {
                $khataUdharCount = 0;
                $posUdharCount = 0;
            }

            $view->with(compact('khataUdharCount', 'posUdharCount'));
        });
    }
}
