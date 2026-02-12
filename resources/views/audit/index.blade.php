@extends('layouts.app')

@section('title', 'Audit Logs')
@section('page-title', 'Audit Trail & Activity Logs')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Action</label>
                <select name="action" class="form-select form-select-sm">
                    <option value="">All Actions</option>
                    <option value="created" {{ request('action') == 'created' ? 'selected' : '' }}>Created</option>
                    <option value="updated" {{ request('action') == 'updated' ? 'selected' : '' }}>Updated</option>
                    <option value="deleted" {{ request('action') == 'deleted' ? 'selected' : '' }}>Deleted</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Model Type</label>
                <input type="text" name="model_type" class="form-control form-control-sm" value="{{ request('model_type') }}" placeholder="e.g., DailyStock">
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-primary">Filter</button>
                <a href="{{ route('audit.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th>Timestamp</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Model</th>
                    <th>Record ID</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td class="small">{{ $log->created_at->format('Y-m-d h:i:s A') }}</td>
                    <td>{{ $log->user->name ?? 'Unknown' }}</td>
                    <td>
                        <span class="badge bg-{{ $log->action === 'created' ? 'success' : ($log->action === 'updated' ? 'warning' : 'danger') }}">
                            {{ ucfirst($log->action) }}
                        </span>
                    </td>
                    <td class="small">{{ class_basename($log->model_type) }}</td>
                    <td>{{ $log->model_id }}</td>
                    <td class="small text-muted">{{ $log->ip_address }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">No audit logs found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $logs->withQueryString()->links() }}</div>
@endsection
