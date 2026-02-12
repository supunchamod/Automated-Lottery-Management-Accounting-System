@extends('layouts.app')

@section('title', 'New Settlement')
@section('page-title', 'Record Assistant Settlement (C+W)')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('settlements.store') }}">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Settlement Date</label>
                            <input type="date" name="settlement_date" class="form-control" id="settlementDate"
                                   value="{{ old('settlement_date', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sales Assistant</label>
                            <select name="sales_assistant_id" class="form-select" id="assistantSelect" required>
                                <option value="">Select Assistant</option>
                                @foreach($assistants as $a)
                                    <option value="{{ $a->id }}" {{ old('sales_assistant_id', request('assistant_id')) == $a->id ? 'selected' : '' }}>
                                        {{ $a->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Total Issued Value (LKR)</label>
                        <input type="number" name="total_issued_value" class="form-control" id="totalIssued"
                               value="{{ old('total_issued_value', $totalIssuedValue) }}" step="0.01" min="0" required>
                        <div class="form-text">Auto-calculated from distributions. Adjust if needed.</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Cash Returned (C) - LKR</label>
                            <input type="number" name="cash_returned" class="form-control" id="cashReturned"
                                   value="{{ old('cash_returned', 0) }}" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Winnings Returned (W) - LKR</label>
                            <input type="number" name="winnings_returned" class="form-control" id="winningsReturned"
                                   value="{{ old('winnings_returned', 0) }}" step="0.01" min="0" required>
                        </div>
                    </div>

                    <div class="alert alert-info" id="balancePreview">
                        <div class="row">
                            <div class="col-md-4"><strong>Total Return (C+W):</strong> <span id="totalReturn">0.00</span></div>
                            <div class="col-md-4"><strong>Balance:</strong> <span id="balanceAmount">0.00</span></div>
                            <div class="col-md-4"><strong>Status:</strong> <span id="statusBadge">-</span></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save Settlement</button>
                        <a href="{{ route('settlements.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updatePreview() {
    const issued = parseFloat(document.getElementById('totalIssued').value) || 0;
    const cash = parseFloat(document.getElementById('cashReturned').value) || 0;
    const winnings = parseFloat(document.getElementById('winningsReturned').value) || 0;
    const totalReturn = cash + winnings;
    const balance = totalReturn - issued;

    document.getElementById('totalReturn').textContent = totalReturn.toFixed(2);
    document.getElementById('balanceAmount').textContent = balance.toFixed(2);
    document.getElementById('balanceAmount').className = balance < 0 ? 'text-danger fw-bold' : (balance > 0 ? 'text-primary fw-bold' : 'text-success fw-bold');

    let status = 'Balanced';
    if (balance < 0) status = 'SHORTAGE (' + Math.abs(balance).toFixed(2) + ' Credit)';
    else if (balance > 0) status = 'EXCESS (+' + balance.toFixed(2) + ')';
    document.getElementById('statusBadge').textContent = status;
}

document.getElementById('cashReturned').addEventListener('input', updatePreview);
document.getElementById('winningsReturned').addEventListener('input', updatePreview);
document.getElementById('totalIssued').addEventListener('input', updatePreview);

// Auto-fetch issued value when assistant/date changes
function fetchIssuedValue() {
    const aid = document.getElementById('assistantSelect').value;
    const date = document.getElementById('settlementDate').value;
    if (aid && date) {
        fetch(`{{ route('settlements.issued-value') }}?assistant_id=${aid}&date=${date}`)
            .then(r => r.json())
            .then(d => {
                document.getElementById('totalIssued').value = d.total_issued_value;
                updatePreview();
            });
    }
}
document.getElementById('assistantSelect').addEventListener('change', fetchIssuedValue);
document.getElementById('settlementDate').addEventListener('change', fetchIssuedValue);

updatePreview();
</script>
@endpush
@endsection
