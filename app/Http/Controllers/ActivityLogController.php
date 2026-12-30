<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Display system activity & route audit logs (Super Admin only).
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $userId = (string) $request->query('user_id', 'all');
        $eventType = (string) $request->query('event_type', 'all');
        $date = (string) $request->query('date', '');
        $search = trim((string) $request->query('search', ''));

        $query = ActivityLog::query()->latest('id');

        if ($userId !== 'all' && $userId !== '') {
            $query->where('user_id', (int) $userId);
        }

        if ($eventType !== 'all' && $eventType !== '') {
            $query->where('event_type', $eventType);
        }

        if ($date !== '') {
            $query->whereDate('created_at', $date);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('route_name', 'like', "%{$search}%")
                    ->orWhere('url', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('user_name', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(40)->withQueryString();
        $users = User::query()->orderBy('name')->get(['id', 'name']);

        return view('activity_logs.index', compact('logs', 'users', 'userId', 'eventType', 'date', 'search'));
    }

    /**
     * Prune logs older than 30 days (Super Admin only).
     */
    public function prune(): RedirectResponse
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        $deleted = ActivityLog::where('created_at', '<', now('Asia/Karachi')->subDays(30))->delete();

        return redirect()
            ->route('activity-logs.index')
            ->with('success', "Pruned {$deleted} log entries older than 30 days.");
    }
}
