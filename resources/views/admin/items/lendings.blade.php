@extends('layouts.dashboard')

@section('title', 'Lendings of ' . $item->name)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="card-title fw-bold mb-1">Lending Table</h5>
                        <p class="text-muted mb-0 small">Data of <span class="text-primary">{{ $item->name }}</span></p>
                    </div>
                    <div>
                        <a href="{{ route('admin.items.index') }}" class="btn text-white px-4 rounded-2 shadow-sm bg-secondary bg-opacity-75">Back</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted">
                            <tr>
                                <th class="fw-medium border-0 rounded-start">#</th>
                                <th class="fw-medium border-0">Item</th>
                                <th class="fw-medium border-0">Total</th>
                                <th class="fw-medium border-0">Name</th>
                                <th class="fw-medium border-0">Ket.</th>
                                <th class="fw-medium border-0">Date</th>
                                <th class="fw-medium border-0 text-center">Returned</th>
                                <th class="fw-medium border-0 rounded-end text-center">Edited By</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($item->lendings as $lending)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $lending->total_lent }}</td>
                                <td>{{ $lending->name }}</td>
                                <td>{{ $lending->keterangan ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($lending->date)->format('d F, Y') }}</td>
                                <td class="text-center">
                                    @if($lending->returned)
                                        <span class="badge rounded-pill fw-normal shadow-sm border border-success text-success bg-transparent px-3 py-2">returned</span>
                                    @else
                                        <span class="badge rounded-pill fw-normal shadow-sm border border-warning text-warning bg-transparent px-3 py-2">not returned</span>
                                    @endif
                                </td>
                                <td class="text-center fw-semibold fs-6">
                                    {{ strtolower($lending->user_name) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No lending data available for this item.</td>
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
