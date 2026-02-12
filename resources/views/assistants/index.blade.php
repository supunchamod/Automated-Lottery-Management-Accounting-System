@extends('layouts.app')

@section('title', 'Sales Assistants')
@section('page-title', 'Sales Assistants')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h6>All Sales Assistants</h6>
    <a href="{{ route('assistants.create') }}" class="btn btn-sm btn-success"><i class="bi bi-plus-circle"></i> Add Assistant</a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>NIC</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assistants as $assistant)
                <tr>
                    <td class="fw-bold">{{ $assistant->name }}</td>
                    <td>{{ $assistant->phone ?? '-' }}</td>
                    <td>{{ $assistant->nic ?? '-' }}</td>
                    <td>{!! $assistant->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' !!}</td>
                    <td>
                        <a href="{{ route('assistants.edit', $assistant) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        @if($assistant->is_active)
                        <form method="POST" action="{{ route('assistants.destroy', $assistant) }}" class="d-inline"
                              onsubmit="return confirm('Deactivate this assistant?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Deactivate</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-3">No assistants found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $assistants->links() }}</div>
@endsection
