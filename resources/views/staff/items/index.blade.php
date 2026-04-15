@extends('layouts.dashboard')

@section('title', 'Items List')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="card-title fw-bold mb-1">Items List</h5>
                        <p class="text-muted mb-0 small">View available items for lending.</p>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted">
                            <tr>
                                <th class="fw-medium border-0 rounded-start">#</th>
                                <th class="fw-medium border-0">Category</th>
                                <th class="fw-medium border-0">Name</th>
                                <th class="fw-medium border-0">Total</th>
                                <th class="fw-medium border-0">Available</th>
                                <th class="fw-medium border-0">Lending Total</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->category->name ?? '-' }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->total }}</td>
                                <td>{{ $item->available_count ?? 0 }}</td>
                                <td>{{ $item->lendings_count }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No items available.</td>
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

