@extends('layouts.dashboard')

@section('title', 'Items Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="card-title fw-bold mb-1">Items Table</h5>
                        <p class="text-muted mb-0 small">Add, delete, update items.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.items.export') }}" class="btn text-white rounded-2 px-4 shadow-sm" style="background-color: #7952b3;">Export Excel</a>
                        <a href="{{ route('admin.items.create') }}" class="btn btn-success text-white rounded-2 px-4 shadow-sm"><i class="bi bi-plus-lg"></i> Add</a>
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
                                <th class="fw-medium border-0 rounded-end text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->category->name ?? '-' }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->total }}</td>
                                <td>{{ $item->available_count }}</td>
                                <td>
                                    @if($item->lending_total > 0)
                                        <a href="{{ route('admin.items.lendings', $item->id) }}" class="text-primary text-decoration-none fw-medium">{{ $item->lending_total }}</a>
                                    @else
                                        0
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.items.edit', $item->id) }}" class="btn btn-sm text-white px-3 rounded" style="background-color: #7952b3;">Edit</a>
                                        @php
                                            $hasActiveLending = $item->lendings->where('returned', false)->isNotEmpty();
                                        @endphp
                                        @if(!$hasActiveLending)
                                        <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger px-3 rounded">Delete</button>
                                        </form>
                                        @else
                                        <span class="badge rounded-pill shadow-sm text-danger bg-transparent border border-danger px-3 py-2 fw-normal" title="Item sedang dipinjam">Cannot Delete</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No items available.</td>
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
