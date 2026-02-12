@extends('layouts.app')

@section('title', 'Edit AC Report')
@section('page-title', 'Edit AC Report: ' . $report->report_date->format('Y-m-d'))

@section('content')
<form method="POST" action="{{ route('accounting.update', $report) }}">
    @csrf @method('PUT')
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header"><h6 class="mb-0">Cash Denomination Breakdown</h6></div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead><tr><th>Denomination</th><th>Count</th></tr></thead>
                        <tbody>
                            @foreach([5000, 2000, 1000, 500, 100, 50, 20, 10] as $denom)
                            <tr>
                                <td>LKR {{ number_format($denom) }}</td>
                                <td><input type="number" name="cash_{{ $denom }}_count" class="form-control form-control-sm"
                                           value="{{ old('cash_'.$denom.'_count', $report->{'cash_'.$denom.'_count'}) }}" min="0" required></td>
                            </tr>
                            @endforeach
                            <tr>
                                <td>Coins</td>
                                <td><input type="number" name="coins_total" class="form-control form-control-sm"
                                           value="{{ old('coins_total', $report->coins_total) }}" step="0.01" min="0" required></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header"><h6 class="mb-0">Inflows & Outflows</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Total Winnings (LKR)</label>
                        <input type="number" name="total_winnings" class="form-control" value="{{ old('total_winnings', $report->total_winnings) }}" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bank Deposits (LKR)</label>
                        <input type="number" name="bank_deposits" class="form-control" value="{{ old('bank_deposits', $report->bank_deposits) }}" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Expenses (LKR)</label>
                        <input type="number" name="total_expenses" class="form-control" value="{{ old('total_expenses', $report->total_expenses) }}" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Tickets Sold Value (LKR)</label>
                        <input type="number" name="total_tickets_sold_value" class="form-control" value="{{ old('total_tickets_sold_value', $report->total_tickets_sold_value) }}" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $report->notes) }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Report</button>
                        <a href="{{ route('accounting.show', $report) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
