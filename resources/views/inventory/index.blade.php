@extends('layouts.app')

@section('title', 'Stock Management')
@section('page-title', 'Stock Management')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Date</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Lottery Type</label>
                <select name="lottery_type_id" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    @foreach($lotteryTypes as $type)
                        <option value="{{ $type->id }}" {{ request('lottery_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }} ({{ $type->category }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('inventory.create') }}" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-circle"></i> Add Stock Entry
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Lottery Type</th>
                        <th>Category</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Face Value</th>
                        <th class="text-end">Total Value</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stocks as $stock)
                    <tr>
                        <td>{{ $stock->stock_date->format('Y-m-d') }}</td>
                        <td>{{ $stock->lotteryType->name }}</td>
                        <td><span class="badge bg-{{ $stock->lotteryType->category === 'NLB' ? 'primary' : 'info' }}">{{ $stock->lotteryType->category }}</span></td>
                        <td class="text-end">{{ number_format($stock->quantity) }}</td>
                        <td class="text-end">{{ number_format($stock->face_value, 2) }}</td>
                        <td class="text-end fw-bold">LKR {{ number_format($stock->total_value, 2) }}</td>
                        <td class="small text-muted">{{ Str::limit($stock->notes, 30) }}</td>
                        <td>
                            <a href="{{ route('inventory.edit', $stock) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('inventory.destroy', $stock) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this stock entry?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Del</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-3">No stock entries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $stocks->withQueryString()->links() }}</div>
@endsection
