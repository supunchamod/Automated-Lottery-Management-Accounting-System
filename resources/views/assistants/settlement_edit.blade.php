@extends('layouts.app')

@section('title', 'Edit Settlement')
@section('page-title', 'Edit Settlement')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <div class="alert alert-secondary">
                    <strong>{{ $settlement->salesAssistant->name }}</strong> | Date: {{ $settlement->settlement_date->format('Y-m-d') }}
                    | Issued: LKR {{ number_format($settlement->total_issued_value, 2) }}
                </div>
                <form method="POST" action="{{ route('settlements.update', $settlement) }}">
                    @csrf @method('PUT')
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Cash Returned (C) - LKR</label>
                            <input type="number" name="cash_returned" class="form-control"
                                   value="{{ old('cash_returned', $settlement->cash_returned) }}" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Winnings Returned (W) - LKR</label>
                            <input type="number" name="winnings_returned" class="form-control"
                                   value="{{ old('winnings_returned', $settlement->winnings_returned) }}" step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $settlement->notes) }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('settlements.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
