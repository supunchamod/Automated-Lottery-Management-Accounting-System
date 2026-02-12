@extends('layouts.app')

@section('title', 'Assistant Performance')
@section('page-title', 'Assistant Performance Report')

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">From</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">To</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-primary">Generate</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Assistant</th>
                    <th class="text-end">Days Worked</th>
                    <th class="text-end">Total Issued</th>
                    <th class="text-end">Total Cash</th>
                    <th class="text-end">Total Winnings</th>
                    <th class="text-end">Total Returned</th>
                    <th class="text-end">Net Balance</th>
                    <th class="text-end">Shortage Days</th>
                </tr>
            </thead>
            <tbody>
                @forelse($performance as $p)
                <tr>
                    <td class="fw-bold">{{ $p['assistant']->name }}</td>
                    <td class="text-end">{{ $p['days_worked'] }}</td>
                    <td class="text-end">{{ number_format($p['total_issued'], 2) }}</td>
                    <td class="text-end">{{ number_format($p['total_cash'], 2) }}</td>
                    <td class="text-end">{{ number_format($p['total_winnings'], 2) }}</td>
                    <td class="text-end">{{ number_format($p['total_returned'], 2) }}</td>
                    <td class="text-end fw-bold {{ $p['total_balance'] < 0 ? 'text-danger' : 'text-success' }}">
                        {{ number_format($p['total_balance'], 2) }}
                    </td>
                    <td class="text-end">
                        @if($p['shortage_count'] > 0)
                            <span class="badge bg-danger">{{ $p['shortage_count'] }}</span>
                        @else
                            <span class="text-success">0</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-3">No data for this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
