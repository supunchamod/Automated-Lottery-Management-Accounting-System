@extends('layouts.app')

@section('title', 'Create Daily AC Report')
@section('page-title', 'Create Daily AC Report')

@section('content')
@if($existingReport)
    <div class="alert alert-warning">
        A report already exists for {{ $date }}. <a href="{{ route('accounting.show', $existingReport) }}">View it here</a>.
    </div>
@endif

<form method="POST" action="{{ route('accounting.store') }}">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header"><h6 class="mb-0">Report Date & Cash Denomination Breakdown</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Report Date</label>
                        <input type="date" name="report_date" class="form-control" value="{{ old('report_date', $date) }}" required>
                    </div>
                    <table class="table table-sm">
                        <thead><tr><th>Denomination</th><th>Count</th><th>Subtotal</th></tr></thead>
                        <tbody>
                            @foreach([5000, 2000, 1000, 500, 100, 50, 20, 10] as $denom)
                            <tr>
                                <td>LKR {{ number_format($denom) }}</td>
                                <td>
                                    <input type="number" name="cash_{{ $denom }}_count" class="form-control form-control-sm denom-input"
                                           data-denom="{{ $denom }}" value="{{ old('cash_'.$denom.'_count', 0) }}" min="0" required>
                                </td>
                                <td class="text-end denom-subtotal" id="sub_{{ $denom }}">0.00</td>
                            </tr>
                            @endforeach
                            <tr>
                                <td>Coins</td>
                                <td><input type="number" name="coins_total" class="form-control form-control-sm" id="coinsInput"
                                           value="{{ old('coins_total', 0) }}" step="0.01" min="0" required></td>
                                <td></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="table-primary">
                                <td colspan="2" class="fw-bold">Cash Total</td>
                                <td class="text-end fw-bold" id="cashTotalDisplay">0.00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header"><h6 class="mb-0">Other Inflows & Outflows</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Total Winnings (LKR)</label>
                        <input type="number" name="total_winnings" class="form-control" id="winningsInput"
                               value="{{ old('total_winnings', $totalWinnings) }}" step="0.01" min="0" required>
                        <div class="form-text">Auto-populated from settlements: {{ number_format($totalWinnings, 2) }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bank Deposits (LKR)</label>
                        <input type="number" name="bank_deposits" class="form-control" id="bankInput"
                               value="{{ old('bank_deposits', 0) }}" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Expenses (LKR)</label>
                        <input type="number" name="total_expenses" class="form-control" id="expensesInput"
                               value="{{ old('total_expenses', $totalExpenses) }}" step="0.01" min="0" required>
                        <div class="form-text">Auto-populated from expenses: {{ number_format($totalExpenses, 2) }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Tickets Sold Value (LKR)</label>
                        <input type="number" name="total_tickets_sold_value" class="form-control" id="ticketsInput"
                               value="{{ old('total_tickets_sold_value', $totalTicketsSoldValue) }}" step="0.01" min="0" required>
                        <div class="form-text">Auto-populated from distributions: {{ number_format($totalTicketsSoldValue, 2) }}</div>
                    </div>
                </div>
            </div>

            <div class="card mb-3 border-primary">
                <div class="card-header bg-primary text-white"><h6 class="mb-0">Grand Total Preview</h6></div>
                <div class="card-body">
                    <p><strong>Grand Total (Cash + Winnings + Bank - Expenses):</strong></p>
                    <h3 id="grandTotalDisplay" class="text-primary">LKR 0.00</h3>
                    <hr>
                    <p><strong>Discrepancy (Grand Total - Tickets Sold):</strong></p>
                    <h4 id="discrepancyDisplay">LKR 0.00</h4>
                    <span id="statusDisplay" class="badge">-</span>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">Create Daily AC Report</button>
        </div>
    </div>
</form>

@push('scripts')
<script>
function recalculate() {
    let cashTotal = 0;
    document.querySelectorAll('.denom-input').forEach(el => {
        const denom = parseInt(el.dataset.denom);
        const count = parseInt(el.value) || 0;
        const sub = denom * count;
        cashTotal += sub;
        document.getElementById('sub_' + denom).textContent = sub.toLocaleString('en', {minimumFractionDigits: 2});
    });
    cashTotal += parseFloat(document.getElementById('coinsInput').value) || 0;
    document.getElementById('cashTotalDisplay').textContent = cashTotal.toLocaleString('en', {minimumFractionDigits: 2});

    const winnings = parseFloat(document.getElementById('winningsInput').value) || 0;
    const bank = parseFloat(document.getElementById('bankInput').value) || 0;
    const expenses = parseFloat(document.getElementById('expensesInput').value) || 0;
    const tickets = parseFloat(document.getElementById('ticketsInput').value) || 0;

    const grand = cashTotal + winnings + bank - expenses;
    const disc = grand - tickets;

    document.getElementById('grandTotalDisplay').textContent = 'LKR ' + grand.toLocaleString('en', {minimumFractionDigits: 2});
    document.getElementById('discrepancyDisplay').textContent = 'LKR ' + disc.toLocaleString('en', {minimumFractionDigits: 2});
    document.getElementById('discrepancyDisplay').className = disc < 0 ? 'text-danger' : (disc > 0 ? 'text-primary' : 'text-success');

    const badge = document.getElementById('statusDisplay');
    if (disc === 0) { badge.textContent = 'BALANCED'; badge.className = 'badge bg-success'; }
    else if (disc > 0) { badge.textContent = 'EXCESS'; badge.className = 'badge bg-primary'; }
    else { badge.textContent = 'SHORTAGE'; badge.className = 'badge bg-danger'; }
}

document.querySelectorAll('input[type="number"]').forEach(el => el.addEventListener('input', recalculate));
recalculate();
</script>
@endpush
@endsection
