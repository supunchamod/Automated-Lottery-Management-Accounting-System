@extends('layouts.app')

@section('title', 'Settlements (C+W)')
@section('page-title', 'Assistant Settlements (C+W Logic)')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Date</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="balanced" {{ request('status') == 'balanced' ? 'selected' : '' }}>Balanced</option>
                    <option value="shortage" {{ request('status') == 'shortage' ? 'selected' : '' }}>Shortage</option>
                    <option value="excess" {{ request('status') == 'excess' ? 'selected' : '' }}>Excess</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                <a href="{{ route('settlements.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
            </div>
            <div class="col-md-3 text-end">
                <a href="{{ route('settlements.create') }}" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-circle"></i> New Settlement
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Assistant</th>
                    <th class="text-end">Issued Value</th>
                    <th class="text-end">Cash (C)</th>
                    <th class="text-end">Winnings (W)</th>
                    <th class="text-end">Total Returned</th>
                    <th class="text-end">Balance</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($settlements as $s)
                <tr>
                    <td>{{ $s->settlement_date->format('Y-m-d') }}</td>
                    <td>{{ $s->salesAssistant->name }}</td>
                    <td class="text-end">{{ number_format($s->total_issued_value, 2) }}</td>
                    <td class="text-end">{{ number_format($s->cash_returned, 2) }}</td>
                    <td class="text-end">{{ number_format($s->winnings_returned, 2) }}</td>
                    <td class="text-end">{{ number_format($s->total_returned, 2) }}</td>
                    <td class="text-end fw-bold {{ $s->balance < 0 ? 'text-danger' : ($s->balance > 0 ? 'text-primary' : 'text-success') }}">
                        {{ number_format($s->balance, 2) }}
                    </td>
                    <td><span class="badge badge-{{ $s->status }}">{{ ucfirst($s->status) }}</span></td>
                    <td>
                        <a href="{{ route('settlements.edit', $s) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-3">No settlements found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $settlements->withQueryString()->links() }}</div>
@endsection
