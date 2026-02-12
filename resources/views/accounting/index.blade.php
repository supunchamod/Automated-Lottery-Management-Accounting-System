@extends('layouts.app')

@section('title', 'Daily AC Reports')
@section('page-title', 'Daily AC Reports')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h6>All Daily Accounting Reports</h6>
    <a href="{{ route('accounting.create') }}" class="btn btn-sm btn-success"><i class="bi bi-plus-circle"></i> Create Report</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th class="text-end">Cash Total</th>
                    <th class="text-end">Winnings</th>
                    <th class="text-end">Bank Deposits</th>
                    <th class="text-end">Expenses</th>
                    <th class="text-end">Grand Total</th>
                    <th class="text-end">Tickets Sold</th>
                    <th class="text-end">Discrepancy</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $r)
                <tr>
                    <td>{{ $r->report_date->format('Y-m-d') }}</td>
                    <td class="text-end">{{ number_format($r->cash_total, 2) }}</td>
                    <td class="text-end">{{ number_format($r->total_winnings, 2) }}</td>
                    <td class="text-end">{{ number_format($r->bank_deposits, 2) }}</td>
                    <td class="text-end text-danger">{{ number_format($r->total_expenses, 2) }}</td>
                    <td class="text-end fw-bold">{{ number_format($r->grand_total, 2) }}</td>
                    <td class="text-end">{{ number_format($r->total_tickets_sold_value, 2) }}</td>
                    <td class="text-end fw-bold {{ $r->discrepancy < 0 ? 'text-danger' : ($r->discrepancy > 0 ? 'text-primary' : 'text-success') }}">
                        {{ number_format($r->discrepancy, 2) }}
                    </td>
                    <td>
                        <span class="badge badge-{{ $r->discrepancy_status }}">{{ ucfirst($r->discrepancy_status) }}</span>
                        @if($r->is_finalized) <span class="badge bg-dark">Final</span> @endif
                    </td>
                    <td>
                        <a href="{{ route('accounting.show', $r) }}" class="btn btn-sm btn-outline-primary">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center text-muted py-3">No reports found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $reports->links() }}</div>
@endsection
