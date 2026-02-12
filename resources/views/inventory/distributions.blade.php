@extends('layouts.app')

@section('title', 'Ticket Distributions')
@section('page-title', 'Ticket Distributions')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small">Date</label>
                        <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Assistant</label>
                        <select name="assistant_id" class="form-select form-select-sm">
                            <option value="">All Assistants</option>
                            @foreach($assistants as $a)
                                <option value="{{ $a->id }}" {{ request('assistant_id') == $a->id ? 'selected' : '' }}>{{ $a->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                        <a href="{{ route('distributions.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Assistant</th>
                            <th>Lottery Type</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Total Value</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($distributions as $dist)
                        <tr>
                            <td>{{ $dist->distribution_date->format('Y-m-d') }}</td>
                            <td>{{ $dist->salesAssistant->name }}</td>
                            <td>{{ $dist->lotteryType->name }} ({{ $dist->lotteryType->category }})</td>
                            <td class="text-end">{{ number_format($dist->quantity_issued) }}</td>
                            <td class="text-end fw-bold">LKR {{ number_format($dist->total_value, 2) }}</td>
                            <td>
                                <form method="POST" action="{{ route('distributions.destroy', $dist) }}" class="d-inline"
                                      onsubmit="return confirm('Delete this distribution?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Del</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">No distributions found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $distributions->withQueryString()->links() }}</div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Distribute Tickets</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('distributions.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="distribution_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Assistant</label>
                        <select name="sales_assistant_id" class="form-select" required>
                            <option value="">Select Assistant</option>
                            @foreach($assistants as $a)
                                <option value="{{ $a->id }}">{{ $a->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lottery Type</label>
                        <select name="lottery_type_id" class="form-select" required>
                            <option value="">Select Type</option>
                            @foreach($lotteryTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }} ({{ $type->category }}) - LKR {{ number_format($type->face_value, 2) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity_issued" class="form-control" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Distribute</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
