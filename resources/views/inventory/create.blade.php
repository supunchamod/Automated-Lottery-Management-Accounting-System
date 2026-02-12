@extends('layouts.app')

@section('title', 'Add Stock Entry')
@section('page-title', 'Add Stock Entry')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('inventory.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Stock Date</label>
                        <input type="date" name="stock_date" class="form-control"
                               value="{{ old('stock_date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lottery Type</label>
                        <select name="lottery_type_id" class="form-select" required id="lotteryType">
                            <option value="">Select Type</option>
                            @foreach($lotteryTypes as $type)
                                <option value="{{ $type->id }}" data-face-value="{{ $type->face_value }}"
                                        {{ old('lottery_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }} ({{ $type->category }}) - LKR {{ number_format($type->face_value, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity (Tickets)</label>
                        <input type="number" name="quantity" class="form-control" id="quantity"
                               value="{{ old('quantity') }}" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Calculated Total Value</label>
                        <input type="text" class="form-control" id="totalValue" readonly
                               placeholder="Select type and enter quantity">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes (optional)</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save Stock Entry</button>
                        <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function calcTotal() {
    const sel = document.getElementById('lotteryType');
    const opt = sel.options[sel.selectedIndex];
    const fv = parseFloat(opt?.dataset?.faceValue || 0);
    const qty = parseInt(document.getElementById('quantity').value || 0);
    document.getElementById('totalValue').value = qty > 0 && fv > 0
        ? 'LKR ' + (fv * qty).toLocaleString('en', {minimumFractionDigits: 2})
        : '';
}
document.getElementById('lotteryType').addEventListener('change', calcTotal);
document.getElementById('quantity').addEventListener('input', calcTotal);
</script>
@endpush
@endsection
