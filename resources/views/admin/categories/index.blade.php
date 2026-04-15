@extends('layouts.dashboard')

@section('title', 'Categories')

@section('content')
<div class="row">
    <div class="col-12">

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-white p-4 d-flex justify-content-between align-items-center border-bottom-0">
                <div>
                    <h5 class="card-title fw-bold text-dark mb-1">Categories Table</h5>
                    <p class="card-text text-muted small mb-0">Add, delete, update <span class="text-danger">categories</span></p>
                </div>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-success px-4" style="background-color: #00c292; border: none; font-weight: 500; border-radius: 8px;">
                    <i class="bi bi-plus-square text-white"></i> Add
                </a>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color: #f8f9fc;">
                            <tr>
                                <th class="text-center text-muted fw-semibold py-3 border-0" style="width: 5%">#</th>
                                <th class="text-muted fw-semibold py-3 border-0" style="width: 25%">Name</th>
                                <th class="text-muted fw-semibold py-3 border-0" style="width: 25%">Division PJ</th>
                                <th class="text-center text-muted fw-semibold py-3 border-0" style="width: 20%">Total Items</th>
                                <th class="text-center text-muted fw-semibold py-3 border-0" style="width: 25%">Action</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($categories as $category)
                            <tr>
                                <td class="text-center text-secondary py-3">{{ $loop->iteration }}</td>
                                <td class="fw-medium text-dark py-3">{{ $category->name }}</td>
                                <td class="text-secondary py-3">{{ $category->division_pj }}</td>
                                <td class="text-center py-3">
                                    <span class="badge bg-light text-dark fw-normal border">0</span>
                                </td>
                                <td class="text-center py-3">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-primary px-3" style="background-color: #6366f1; border: none; border-radius: 6px;">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger px-3" style="background-color: #ef4444; border: none; border-radius: 6px;">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    No categories available. Click "Add" to create a new one.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
