@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar-day fs-1 text-primary"></i>
                <h5 class="mt-3">Daily Report</h5>
                <p class="text-muted">View complete daily summary including stock, settlements, expenses, and AC report.</p>
                <form method="GET" action="{{ route('reports.daily') }}" class="mt-3">
                    <div class="mb-2">
                        <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    <button class="btn btn-primary w-100">View Daily Report</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar-month fs-1 text-success"></i>
                <h5 class="mt-3">Monthly Summary</h5>
                <p class="text-muted">Monthly aggregated financial summary across all daily AC reports.</p>
                <form method="GET" action="{{ route('reports.monthly') }}" class="mt-3">
                    <div class="mb-2">
                        <input type="month" name="month" class="form-control" value="{{ date('Y-m') }}">
                    </div>
                    <button class="btn btn-success w-100">View Monthly Report</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-person-lines-fill fs-1 text-warning"></i>
                <h5 class="mt-3">Assistant Performance</h5>
                <p class="text-muted">Track each assistant's performance including shortages and settlements.</p>
                <form method="GET" action="{{ route('reports.assistant-performance') }}" class="mt-3">
                    <div class="mb-2">
                        <input type="date" name="start_date" class="form-control mb-1" value="{{ date('Y-m-01') }}" placeholder="Start">
                        <input type="date" name="end_date" class="form-control" value="{{ date('Y-m-d') }}" placeholder="End">
                    </div>
                    <button class="btn btn-warning w-100">View Performance</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
