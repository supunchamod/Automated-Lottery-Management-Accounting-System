@extends('layouts.app')

@section('title', 'Lottery Types')
@section('page-title', 'Lottery Types')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th class="text-end">Face Value (LKR)</th>
                            <th>Status</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lotteryTypes as $type)
                        <tr>
                            <td class="fw-bold">{{ $type->name }}</td>
                            <td><span class="badge bg-{{ $type->category === 'NLB' ? 'primary' : 'info' }}">{{ $type->category }}</span></td>
                            <td class="text-end">{{ number_format($type->face_value, 2) }}</td>
                            <td>{!! $type->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' !!}</td>
                            <td class="small text-muted">{{ $type->description }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No lottery types defined.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $lotteryTypes->links() }}</div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Add Lottery Type</h6></div>
            <div class="card-body">
                <form method="POST" action="{{ route('inventory.lottery-types.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g., Mahajana Sampatha" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select" required>
                            <option value="NLB">NLB (National Lottery Board)</option>
                            <option value="DLB">DLB (Development Lottery Board)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Face Value (LKR)</label>
                        <input type="number" name="face_value" class="form-control" step="0.01" min="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Add Type</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
