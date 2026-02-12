@extends('layouts.app')

@section('title', 'Monthly Summary')
@section('page-title', 'Monthly Summary: ' . $month)

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-2"><div class="card stat-card"><div class="card-body text-center"><div class="small text-muted">Total Cash</div><div class="fw-bold">LKR {{ number_format($totalCash, 2) }}</div></div></div></div>
    <div class="col-md-2"><div class="card stat-card"><div class="card-body text-center"><div class="small text-muted">Total Winnings</div><div class="fw-bold">LKR {{ number_format($totalWinnings, 2) }}</div></div></div></div>
    <div class="col-md-2"><div class="card stat-card"><div class="card-body text-center"><div class="small text-muted">Bank Deposits</div><div class="fw-bold">LKR {{ number_format($totalBankDeposits, 2) }}</div></div></div></div>
    <div class="col-md-2"><div class="card stat-card"><div class="card-body text-center"><div class="small text-muted">Total Expenses</div><div class="fw-bold text-danger">LKR {{ number_format($totalExpenses, 2) }}</div></div></div></div>
    <div class="col-md-2"><div class="card stat-card"><div class="card-body text-center"><div class="small text-muted">Tickets Sold</div><div class="fw-bold">LKR {{ number_format($totalTicketsSold, 2) }}</div></div></div></div>
    <div class="col-md-2"><div class="card stat-card bg-primary text-white"><div class="card-body text-center"><div class="small opacity-75">Grand Total</div><div class="fw-bold">LKR {{ number_format($totalGrand, 2) }}</div></div></div></div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th class="text-end">Cash</th>
                    <th class="text-end">Winnings</th>
                    <th class="text-end">Bank</th>
                    <th class="text-end">Expenses</th>
                    <th class="text-end">Grand Total</th>
                    <th class="text-end">Discrepancy</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $r)
                <tr>
                    <td><a href="{{ route('accounting.show', $r) }}">{{ $r->report_date->format('M d, D') }}</a></td>
                    <td class="text-end">{{ number_format($r->cash_total, 2) }}</td>
                    <td class="text-end">{{ number_format($r->total_winnings, 2) }}</td>
                    <td class="text-end">{{ number_format($r->bank_deposits, 2) }}</td>
                    <td class="text-end text-danger">{{ number_format($r->total_expenses, 2) }}</td>
                    <td class="text-end fw-bold">{{ number_format($r->grand_total, 2) }}</td>
                    <td class="text-end {{ $r->discrepancy < 0 ? 'text-danger' : 'text-success' }}">{{ number_format($r->discrepancy, 2) }}</td>
                    <td><span class="badge badge-{{ $r->discrepancy_status }}">{{ ucfirst($r->discrepancy_status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-3">No reports for this month.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
