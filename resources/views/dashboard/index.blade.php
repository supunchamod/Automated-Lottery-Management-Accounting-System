@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="small opacity-75">Today's Stock Value</div>
                        <div class="fs-4 fw-bold">LKR {{ number_format($todayStockValue, 2) }}</div>
                    </div>
                    <i class="bi bi-box-seam fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="small opacity-75">Active Assistants</div>
                        <div class="fs-4 fw-bold">{{ $activeAssistants }}</div>
                    </div>
                    <i class="bi bi-people fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="small opacity-75">Today's Expenses</div>
                        <div class="fs-4 fw-bold">LKR {{ number_format($todayExpenses, 2) }}</div>
                    </div>
                    <i class="bi bi-receipt fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card {{ $shortages->count() > 0 ? 'bg-danger' : 'bg-info' }} text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="small opacity-75">Shortage Flags</div>
                        <div class="fs-4 fw-bold">{{ $shortages->count() }}</div>
                    </div>
                    <i class="bi bi-exclamation-triangle fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Today's Settlements -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Today's Assistant Settlements</h6>
                <a href="{{ route('settlements.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus"></i> New Settlement
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Assistant</th>
                                <th class="text-end">Issued</th>
                                <th class="text-end">Cash (C)</th>
                                <th class="text-end">Winnings (W)</th>
                                <th class="text-end">Balance</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todaySettlements as $settlement)
                            <tr>
                                <td>{{ $settlement->salesAssistant->name }}</td>
                                <td class="text-end">{{ number_format($settlement->total_issued_value, 2) }}</td>
                                <td class="text-end">{{ number_format($settlement->cash_returned, 2) }}</td>
                                <td class="text-end">{{ number_format($settlement->winnings_returned, 2) }}</td>
                                <td class="text-end fw-bold {{ $settlement->balance < 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($settlement->balance, 2) }}
                                </td>
                                <td>
                                    <span class="badge badge-{{ $settlement->status }}">
                                        {{ ucfirst($settlement->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-3">No settlements recorded today.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Report Status -->
    <div class="col-md-4">
        @if(auth()->user()->isAdmin())
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Today's AC Report</h6></div>
            <div class="card-body">
                @if($todayReport)
                    <p class="mb-1"><strong>Grand Total:</strong> LKR {{ number_format($todayReport->grand_total, 2) }}</p>
                    <p class="mb-1">
                        <strong>Discrepancy:</strong>
                        <span class="fw-bold {{ $todayReport->discrepancy < 0 ? 'text-danger' : ($todayReport->discrepancy > 0 ? 'text-primary' : 'text-success') }}">
                            LKR {{ number_format($todayReport->discrepancy, 2) }}
                        </span>
                    </p>
                    <p class="mb-2">
                        <span class="badge badge-{{ $todayReport->discrepancy_status }}">{{ ucfirst($todayReport->discrepancy_status) }}</span>
                        @if($todayReport->is_finalized)
                            <span class="badge bg-dark">Finalized</span>
                        @endif
                    </p>
                    <a href="{{ route('accounting.show', $todayReport) }}" class="btn btn-sm btn-outline-primary">View Full Report</a>
                @else
                    <p class="text-muted mb-2">No report created for today yet.</p>
                    <a href="{{ route('accounting.create') }}" class="btn btn-sm btn-primary">Create Report</a>
                @endif
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-header"><h6 class="mb-0">Quick Actions</h6></div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('inventory.create') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> Add Stock
                </a>
                <a href="{{ route('distributions.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-truck"></i> Distribute Tickets
                </a>
                <a href="{{ route('settlements.create') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-cash-stack"></i> Record Settlement
                </a>
                <a href="{{ route('expenses.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-receipt"></i> Record Expense
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
