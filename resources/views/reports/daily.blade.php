@extends('layouts.app')

@section('title', 'Daily Report - ' . $date)
@section('page-title', 'Daily Report: ' . $date)

@section('content')
<div class="row g-3">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Stock Received</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Lottery Type</th><th class="text-end">Qty</th><th class="text-end">Value</th></tr></thead>
                    <tbody>
                        @forelse($stocks as $stock)
                        <tr>
                            <td>{{ $stock->lotteryType->name }} ({{ $stock->lotteryType->category }})</td>
                            <td class="text-end">{{ number_format($stock->quantity) }}</td>
                            <td class="text-end">{{ number_format($stock->total_value, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted">No stock entries.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot><tr class="table-secondary fw-bold"><td>Total</td><td></td><td class="text-end">LKR {{ number_format($stocks->sum('total_value'), 2) }}</td></tr></tfoot>
                </table>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Expenses</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Category</th><th>Description</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse($expenses as $e)
                        <tr>
                            <td>{{ $e->category->name }}</td>
                            <td>{{ $e->description }}</td>
                            <td class="text-end">{{ number_format($e->amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted">No expenses.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot><tr class="table-secondary fw-bold"><td colspan="2">Total Expenses</td><td class="text-end">LKR {{ number_format($expenses->sum('amount'), 2) }}</td></tr></tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header"><h6 class="mb-0">Assistant Settlements</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Assistant</th><th class="text-end">Issued</th><th class="text-end">C+W</th><th class="text-end">Balance</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($settlements as $s)
                        <tr>
                            <td>{{ $s->salesAssistant->name }}</td>
                            <td class="text-end">{{ number_format($s->total_issued_value, 2) }}</td>
                            <td class="text-end">{{ number_format($s->total_returned, 2) }}</td>
                            <td class="text-end {{ $s->balance < 0 ? 'text-danger' : 'text-success' }}">{{ number_format($s->balance, 2) }}</td>
                            <td><span class="badge badge-{{ $s->status }}">{{ ucfirst($s->status) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted">No settlements.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($report)
        <div class="card border-primary">
            <div class="card-header bg-primary text-white"><h6 class="mb-0">AC Report Summary</h6></div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr><td>Cash Total</td><td class="text-end">LKR {{ number_format($report->cash_total, 2) }}</td></tr>
                    <tr><td>Winnings</td><td class="text-end">LKR {{ number_format($report->total_winnings, 2) }}</td></tr>
                    <tr><td>Bank Deposits</td><td class="text-end">LKR {{ number_format($report->bank_deposits, 2) }}</td></tr>
                    <tr class="text-danger"><td>Expenses</td><td class="text-end">LKR {{ number_format($report->total_expenses, 2) }}</td></tr>
                    <tr class="border-top"><td class="fw-bold">Grand Total</td><td class="text-end fw-bold text-primary">LKR {{ number_format($report->grand_total, 2) }}</td></tr>
                    <tr><td>Tickets Sold Value</td><td class="text-end">LKR {{ number_format($report->total_tickets_sold_value, 2) }}</td></tr>
                    <tr class="border-top"><td class="fw-bold">Discrepancy</td>
                        <td class="text-end fw-bold {{ $report->discrepancy < 0 ? 'text-danger' : 'text-success' }}">
                            LKR {{ number_format($report->discrepancy, 2) }}
                            <span class="badge badge-{{ $report->discrepancy_status }}">{{ ucfirst($report->discrepancy_status) }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        @else
        <div class="alert alert-warning">No AC Report created for this date.</div>
        @endif
    </div>
</div>
@endsection
