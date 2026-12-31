@extends('layouts.app')

@section('title', 'Activity Logs — Fateh Jang Honda')
@section('page-title', 'System Activity & Route Logs')
@section('page-subtitle', 'Track user logins, route hits, and data entries across the showroom (Super Admin)')

@section('page-actions')
    <form action="{{ route('activity-logs.prune') }}" method="POST" class="d-inline" data-confirm="Delete activity logs older than 30 days?">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm rounded-2 px-3 py-1 fw-semibold" style="font-size: 0.76rem;">
            <i class="bi bi-trash3 me-1"></i> Prune &gt; 30 Days
        </button>
    </form>
@endsection

@section('content')
    <!-- Filters -->
    <div class="vip-card p-2 p-sm-3 mb-3">
        <form action="{{ route('activity-logs.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-3 col-lg-2">
                <label for="user_id" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.68rem;">USER</label>
                <select id="user_id" name="user_id" class="form-select form-select-sm bg-light">
                    <option value="all" @selected($userId === 'all')>All Users</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" @selected((string) $userId === (string) $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <label for="event_type" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.68rem;">EVENT TYPE</label>
                <select id="event_type" name="event_type" class="form-select form-select-sm bg-light">
                    <option value="all" @selected($eventType === 'all')>All Events</option>
                    <option value="created" @selected($eventType === 'created')>Created Record</option>
                    <option value="updated" @selected($eventType === 'updated')>Updated (Old vs New)</option>
                    <option value="deleted" @selected($eventType === 'deleted')>Deleted Record</option>
                    <option value="login" @selected($eventType === 'login')>Login</option>
                    <option value="logout" @selected($eventType === 'logout')>Logout</option>
                    <option value="failed_login" @selected($eventType === 'failed_login')>Failed Login</option>
                    <option value="action" @selected($eventType === 'action')>Form Submit (POST/PUT/DEL)</option>
                    <option value="visit" @selected($eventType === 'visit')>Route Visit (GET)</option>
                </select>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <label for="date" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.68rem;">DATE</label>
                <input type="date" id="date" name="date" value="{{ $date }}" class="form-control form-control-sm bg-light">
            </div>

            <div class="col-6 col-md-3 col-lg-4">
                <label for="search" class="form-label mb-1 fw-semibold text-muted" style="font-size: 0.68rem;">SEARCH ROUTE / URL / IP</label>
                <input type="text" id="search" name="search" value="{{ $search }}" class="form-control form-control-sm bg-light" placeholder="e.g. pos.checkout, 127.0.0.1...">
            </div>

            <div class="col-12 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-honda btn-sm rounded-2 fw-semibold flex-grow-1">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                <a href="{{ route('activity-logs.index') }}" class="btn btn-light border btn-sm rounded-2" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="vip-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>User &amp; Role</th>
                        <th>Event</th>
                        <th>Method</th>
                        <th>Route / URL</th>
                        <th>IP</th>
                        <th class="text-end">Payload</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        @php
                            $badgeClass = match ($log->event_type) {
                                'created' => 'bg-success bg-opacity-10 text-success',
                                'updated' => 'bg-warning bg-opacity-10 text-warning',
                                'deleted' => 'bg-danger bg-opacity-10 text-danger',
                                'login' => 'bg-success bg-opacity-10 text-success',
                                'logout' => 'bg-secondary bg-opacity-10 text-secondary',
                                'failed_login' => 'bg-danger bg-opacity-10 text-danger',
                                'action' => 'bg-primary bg-opacity-10 text-primary',
                                default => 'bg-light text-dark border',
                            };
                        @endphp
                        <tr>
                            <td class="text-muted" style="font-size: 0.76rem;">
                                {{ $log->created_at?->timezone('Asia/Karachi')->format('d M Y, h:i:s A') }}
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $log->user_name ?: 'Guest' }}</div>
                                <small class="text-muted">{{ $log->role_name ?: '—' }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $badgeClass }} rounded-pill px-2 py-1" style="font-size: 0.68rem;">
                                    {{ strtoupper(str_replace('_', ' ', $log->event_type)) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-dark bg-opacity-10 text-dark fw-semibold">{{ $log->method }}</span>
                            </td>
                            <td style="max-width: 320px; white-space: normal; word-break: break-word;">
                                <div class="fw-semibold text-dark" style="font-size: 0.78rem;">{{ $log->route_name ?: $log->description }}</div>
                                <small class="text-muted" style="font-size: 0.7rem;">{{ $log->url }}</small>
                            </td>
                            <td class="text-muted" style="font-size: 0.76rem;">{{ $log->ip_address }}</td>
                            <td class="text-end">
                                @if (! empty($log->payload))
                                    <button
                                        type="button"
                                        class="btn btn-outline-honda btn-sm rounded-2 px-2 py-0"
                                        style="font-size: 0.72rem;"
                                        onclick='showPayloadModal(@json($log->route_name ?? $log->description), @json($log->payload))'
                                    >
                                        <i class="bi bi-braces"></i> Data
                                    </button>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No activity logs recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="p-3 border-top">
                {{ $logs->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <!-- Payload Modal -->
    <div class="modal fade" id="payloadModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header py-2">
                    <h5 class="modal-title h6 fw-bold" id="payloadModalTitle">Submitted Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="payloadModalContainer">
                    <pre id="payloadModalBody" class="bg-light p-3 rounded-3 border mb-0 small" style="max-height: 380px; overflow-y: auto;"></pre>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function escapeHtml(val) {
            const str = val === null || val === undefined ? '—' : (typeof val === 'object' ? JSON.stringify(val) : String(val));
            return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        }

        function showPayloadModal(title, payload) {
            document.getElementById('payloadModalTitle').textContent = 'Details: ' + title;
            const container = document.getElementById('payloadModalContainer');

            if (payload && payload.old && payload.new) {
                let rows = '';
                Object.keys(payload.new).forEach(key => {
                    rows += `<tr>
                        <td class="fw-semibold text-dark">${escapeHtml(key)}</td>
                        <td class="text-danger">${escapeHtml(payload.old[key])}</td>
                        <td class="text-success fw-semibold">${escapeHtml(payload.new[key])}</td>
                    </tr>`;
                });
                container.innerHTML = `<div class="table-responsive"><table class="table table-sm table-bordered mb-0 small">
                    <thead class="table-light"><tr><th>Field</th><th>Old Value</th><th>New Value</th></tr></thead>
                    <tbody>${rows}</tbody>
                </table></div>`;
            } else if (payload && payload.deleted_record) {
                let rows = '';
                Object.entries(payload.deleted_record).forEach(([key, val]) => {
                    rows += `<tr>
                        <td class="fw-semibold text-dark" style="width: 35%;">${escapeHtml(key)}</td>
                        <td class="text-danger">${escapeHtml(val)}</td>
                    </tr>`;
                });
                container.innerHTML = `<div class="alert alert-danger py-2 small mb-2"><strong>Deleted Record Data (ID: ${escapeHtml(payload.deleted_record.id)})</strong></div>
                    <div class="table-responsive" style="max-height: 360px; overflow-y: auto;"><table class="table table-sm table-bordered mb-0 small">
                    <thead class="table-light"><tr><th>Column</th><th>Deleted Value</th></tr></thead>
                    <tbody>${rows}</tbody>
                </table></div>`;
            } else {
                container.innerHTML = `<pre class="bg-light p-3 rounded-3 border mb-0 small" style="max-height: 380px; overflow-y: auto;">${escapeHtml(JSON.stringify(payload, null, 2))}</pre>`;
            }

            const modal = new bootstrap.Modal(document.getElementById('payloadModal'));
            modal.show();
        }
    </script>
@endpush
