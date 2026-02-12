@extends('layouts.app')

@section('title', 'Edit Stock Entry')
@section('page-title', 'Edit Stock Entry')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('inventory.update', $stock) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Stock Date</label>
                        <input type="date" name="stock_date" class="form-control"
                               value="{{ old('stock_date', $stock->stock_date->format('Y-m-d')) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lottery Type</label>
                        <select name="lottery_type_id" class="form-select" required>
                            @foreach($lotteryTypes as $type)
                                <option value="{{ $type->id }}" {{ $stock->lottery_type_id == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }} ({{ $type->category }}) - LKR {{ number_format($type->face_value, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control"
                               value="{{ old('quantity', $stock->quantity) }}" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $stock->notes) }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
