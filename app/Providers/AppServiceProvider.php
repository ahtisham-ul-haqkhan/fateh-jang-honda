<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\BikeModel;
use App\Models\BikeSale;
use App\Models\BikeStockEntry;
use App\Models\Customer;
use App\Models\CustomerTransaction;
use App\Models\PartStockEntry;
use App\Models\Permission;
use App\Models\PosCustomerTransaction;
use App\Models\PosSale;
use App\Models\PosSaleItem;
use App\Models\Role;
use App\Models\SparePart;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        Paginator::useBootstrapFive();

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

        Event::listen(Login::class, function (Login $event) {
            try {
                if (! Schema::hasTable('activity_logs')) {
                    return;
                }
                /** @var User $user */
                $user = $event->user;
                ActivityLog::create([
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'role_name' => $user->role?->name,
                    'event_type' => 'login',
                    'method' => 'POST',
                    'route_name' => 'login.attempt',
                    'url' => request()->fullUrl(),
                    'description' => "User logged in ({$user->email})",
                    'status_code' => 200,
                    'ip_address' => request()->ip(),
                    'user_agent' => Str::limit((string) request()->userAgent(), 300, ''),
                    'created_at' => now('Asia/Karachi'),
                ]);
            } catch (\Throwable) {
            }
        });

        Event::listen(Logout::class, function (Logout $event) {
            try {
                if (! Schema::hasTable('activity_logs') || ! $event->user) {
                    return;
                }
                /** @var User $user */
                $user = $event->user;
                ActivityLog::create([
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'role_name' => $user->role?->name,
                    'event_type' => 'logout',
                    'method' => 'POST',
                    'route_name' => 'logout',
                    'url' => request()->fullUrl(),
                    'description' => "User logged out ({$user->email})",
                    'status_code' => 200,
                    'ip_address' => request()->ip(),
                    'user_agent' => Str::limit((string) request()->userAgent(), 300, ''),
                    'created_at' => now('Asia/Karachi'),
                ]);
            } catch (\Throwable) {
            }
        });

        Event::listen(Failed::class, function (Failed $event) {
            try {
                if (! Schema::hasTable('activity_logs')) {
                    return;
                }
                $email = (string) ($event->credentials['email'] ?? 'unknown');
                ActivityLog::create([
                    'user_id' => $event->user?->id,
                    'user_name' => $event->user?->name ?? $email,
                    'role_name' => $event->user?->role?->name,
                    'event_type' => 'failed_login',
                    'method' => 'POST',
                    'route_name' => 'login.attempt',
                    'url' => request()->fullUrl(),
                    'description' => "Failed login attempt for {$email}",
                    'status_code' => 401,
                    'ip_address' => request()->ip(),
                    'user_agent' => Str::limit((string) request()->userAgent(), 300, ''),
                    'created_at' => now('Asia/Karachi'),
                ]);
            } catch (\Throwable) {
            }
        });

        $auditedModels = [
            BikeModel::class,
            BikeSale::class,
            BikeStockEntry::class,
            Customer::class,
            CustomerTransaction::class,
            PartStockEntry::class,
            PosCustomerTransaction::class,
            PosSale::class,
            PosSaleItem::class,
            Role::class,
            SparePart::class,
            User::class,
        ];

        $sanitizeAttrs = static function (array $attrs): array {
            foreach (['password', 'remember_token'] as $secretKey) {
                if (array_key_exists($secretKey, $attrs)) {
                    $attrs[$secretKey] = '[HIDDEN]';
                }
            }

            return $attrs;
        };

        $writeModelAudit = static function (string $eventType, $model, array $payload) {
            try {
                if (app()->runningInConsole() || ! Schema::hasTable('activity_logs')) {
                    return;
                }

                $authUser = auth()->user();
                $modelName = class_basename($model);
                $modelId = $model->getKey();
                $req = request();

                ActivityLog::create([
                    'user_id' => $authUser?->id,
                    'user_name' => $authUser?->name ?? 'System',
                    'role_name' => $authUser?->role?->name,
                    'event_type' => $eventType,
                    'method' => strtoupper($req->method()),
                    'route_name' => "{$modelName} #{$modelId}",
                    'url' => Str::limit($req->fullUrl(), 500, ''),
                    'description' => ucfirst($eventType)." {$modelName} #{$modelId}",
                    'payload' => $payload,
                    'status_code' => 200,
                    'ip_address' => $req->ip(),
                    'user_agent' => Str::limit((string) $req->userAgent(), 300, ''),
                    'created_at' => now('Asia/Karachi'),
                ]);
            } catch (\Throwable) {
            }
        };

        foreach ($auditedModels as $modelClass) {
            $modelClass::created(function ($model) use ($sanitizeAttrs, $writeModelAudit) {
                $writeModelAudit('created', $model, [
                    'new' => $sanitizeAttrs($model->getAttributes()),
                ]);
            });

            $modelClass::updated(function ($model) use ($sanitizeAttrs, $writeModelAudit) {
                $dirty = $model->getDirty();
                unset($dirty['updated_at'], $dirty['remember_token']);
                if (empty($dirty)) {
                    return;
                }

                $old = [];
                $new = [];
                foreach ($dirty as $key => $newVal) {
                    $old[$key] = $model->getOriginal($key);
                    $new[$key] = $newVal;
                }

                $writeModelAudit('updated', $model, [
                    'old' => $sanitizeAttrs($old),
                    'new' => $sanitizeAttrs($new),
                ]);
            });

            $modelClass::deleted(function ($model) use ($sanitizeAttrs, $writeModelAudit) {
                $writeModelAudit('deleted', $model, [
                    'deleted_record' => $sanitizeAttrs($model->getOriginal()),
                ]);
            });
        }
    }
}
