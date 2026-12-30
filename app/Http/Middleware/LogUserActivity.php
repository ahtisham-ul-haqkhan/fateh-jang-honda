<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class LogUserActivity
{
    /**
     * Log authenticated user route hits and data-changing actions.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            $user = $request->user();
            if (! $user || ! Schema::hasTable('activity_logs')) {
                return $response;
            }

            $routeName = $request->route()?->getName();
            if (in_array($routeName, ['activity-logs.index', 'logout'], true)) {
                return $response;
            }

            $method = strtoupper($request->method());
            $eventType = in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true) ? 'action' : 'visit';

            $payload = null;
            if ($eventType === 'action') {
                $raw = $request->except([
                    '_token',
                    '_method',
                    'password',
                    'password_confirmation',
                    'current_password',
                ]);
                $payload = empty($raw) ? null : $raw;
            }

            ActivityLog::create([
                'user_id' => $user->id,
                'user_name' => $user->name,
                'role_name' => $user->role?->name,
                'event_type' => $eventType,
                'method' => $method,
                'route_name' => $routeName,
                'url' => Str::limit($request->fullUrl(), 500, ''),
                'description' => $this->buildDescription($method, $routeName, $request->path()),
                'payload' => $payload,
                'status_code' => $response->getStatusCode(),
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 300, ''),
                'created_at' => now('Asia/Karachi'),
            ]);
        } catch (\Throwable) {
            // Never interrupt user requests if logging fails.
        }

        return $response;
    }

    private function buildDescription(string $method, ?string $routeName, string $path): string
    {
        if ($routeName) {
            return "{$method} {$routeName}";
        }

        return "{$method} /".ltrim($path, '/');
    }
}
