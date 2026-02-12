@extends('layouts.app')

@section('title', 'AC Report - ' . $report->report_date->format('Y-m-d'))
@section('page-title', 'Daily AC Report: ' . $report->report_date->format('D, M d, Y'))

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Cash Denomination Breakdown</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Denomination</th><th class="text-end">Count</th><th class="text-end">Subtotal (LKR)</th></tr></thead>
                    <tbody>
                        @foreach([5000 => $report->cash_5000_count, 2000 => $report->cash_2000_count, 1000 => $report->cash_1000_count, 500 => $report->cash_500_count, 100 => $report->cash_100_count, 50 => $report->cash_50_count, 20 => $report->cash_20_count, 10 => $report->cash_10_count] as $denom => $count)
                        <tr>
                            <td>LKR {{ number_format($denom) }}</td>
                            <td class="text-end">{{ $count }}</td>
                            <td class="text-end">{{ number_format($denom * $count, 2) }}</td>
                        </tr>
                        @endforeach
                        <tr><td>Coins</td><td></td><td class="text-end">{{ number_format($report->coins_total, 2) }}</td></tr>
                    </tbody>
                    <tfoot>
                        <tr class="table-primary fw-bold"><td colspan="2">Cash Total</td><td class="text-end">LKR {{ number_format($report->cash_total, 2) }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Settlements on This Day</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Assistant</th><th class="text-end">Issued</th><th class="text-end">C+W</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($settlements as $s)
                        <tr>
                            <td>{{ $s->salesAssistant->name }}</td>
                            <td class="text-end">{{ number_format($s->total_issued_value, 2) }}</td>
                            <td class="text-end">{{ number_format($s->total_returned, 2) }}</td>
                            <td><span class="badge badge-{{ $s->status }}">{{ ucfirst($s->status) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted">No settlements.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-3 border-primary">
            <div class="card-header bg-primary text-white"><h6 class="mb-0">Financial Summary</h6></div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><td>Cash Total</td><td class="text-end fw-bold">LKR {{ number_format($report->cash_total, 2) }}</td></tr>
                    <tr><td>+ Total Winnings</td><td class="text-end">LKR {{ number_format($report->total_winnings, 2) }}</td></tr>
                    <tr><td>+ Bank Deposits</td><td class="text-end">LKR {{ number_format($report->bank_deposits, 2) }}</td></tr>
                    <tr class="text-danger"><td>- Total Expenses</td><td class="text-end">LKR {{ number_format($report->total_expenses, 2) }}</td></tr>
                    <tr class="border-top"><td class="fw-bold fs-5">Grand Total</td><td class="text-end fw-bold fs-5 text-primary">LKR {{ number_format($report->grand_total, 2) }}</td></tr>
                </table>
                <hr>
                <table class="table table-borderless mb-0">
                    <tr><td>Total Tickets Sold Value</td><td class="text-end">LKR {{ number_format($report->total_tickets_sold_value, 2) }}</td></tr>
                    <tr class="border-top">
                        <td class="fw-bold">Discrepancy</td>
                        <td class="text-end fw-bold {{ $report->discrepancy < 0 ? 'text-danger' : ($report->discrepancy > 0 ? 'text-primary' : 'text-success') }}">
                            LKR {{ number_format($report->discrepancy, 2) }}
                        </td>
                    </tr>
                </table>
                <div class="mt-2">
                    <span class="badge badge-{{ $report->discrepancy_status }} fs-6">{{ strtoupper($report->discrepancy_status) }}</span>
                    @if($report->is_finalized) <span class="badge bg-dark fs-6">FINALIZED</span> @endif
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Expenses on This Day</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Category</th><th>Description</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse($expenses as $e)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $e->category->name }}</span></td>
                            <td>{{ $e->description }}</td>
                            <td class="text-end">{{ number_format($e->amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted">No expenses.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($report->notes)
        <div class="card mb-3">
            <div class="card-body"><strong>Notes:</strong> {{ $report->notes }}</div>
        </div>
        @endif

        <div class="d-flex gap-2">
            @if(!$report->is_finalized)
                <a href="{{ route('accounting.edit', $report) }}" class="btn btn-outline-primary">Edit Report</a>
                <form method="POST" action="{{ route('accounting.finalize', $report) }}" onsubmit="return confirm('Finalize this report? It cannot be edited afterwards.')">
                    @csrf
                    <button class="btn btn-success">Finalize Report</button>
                </form>
            @endif
            <a href="{{ route('accounting.index') }}" class="btn btn-outline-secondary">Back to List</a>
        </div>

        <div class="mt-3 small text-muted">
            Created by: {{ $report->createdBy->name ?? 'N/A' }} on {{ $report->created_at->format('M d, Y h:i A') }}
            @if($report->updatedBy)
                | Last updated by: {{ $report->updatedBy->name }} on {{ $report->updated_at->format('M d, Y h:i A') }}
            @endif
        </div>
    </div>
</div>
@endsection
