@extends('layouts.dashboard')

@section('title', 'Lending Management')

<style>
    .modal {
    z-index: 1055 !important;
}

.modal-backdrop {
    z-index: 1050 !important;
}
</style>

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="card-title fw-bold mb-1">Lending Table</h5>
                        <p class="text-muted mb-0 small">Data of Lendings</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('staff.lendings.export') }}" class="btn text-white px-4 rounded-2 shadow-sm" style="background-color: #7952b3;">Export Excel</a>
                        <a href="{{ route('staff.lendings.create') }}" class="btn btn-success text-white px-4 rounded-2 shadow-sm"><i class="bi bi-plus-lg"></i> Add</a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0" role="alert" style="background-color: #d1e7dd; color: #0f5132;">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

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
                                <th class="fw-medium border-0">Return Date</th>
                                <th class="fw-medium border-0 text-center">Edited By</th>
                                <th class="fw-medium border-0 rounded-end text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @forelse($lendings as $lending)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $lending->item->name }}</td>
                                <td>{{ $lending->total_lent }}</td>
                                <td>{{ $lending->name }}</td>
                                <td>{{ $lending->keterangan ?? '-' }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($lending->date)->format('d M Y, H:i') }}
                                </td>

                                <td>
                                    @if($lending->returned && $lending->return_date)
                                        <span class="badge rounded-pill shadow-sm text-info bg-transparent border border-info px-3 py-2 fw-normal">
                                            {{ \Carbon\Carbon::parse($lending->return_date)->format('d M Y, H:i') }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center fw-semibold text-lowercase">
                                    {{ $lending->user_name }}
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        @if(!$lending->returned)
                                            <form action="{{ route('staff.lendings.update', $lending->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-warning text-white btn-sm px-3 rounded shadow-sm">Returned</button>
                                            </form>
                                        @endif
                                        @if($lending->returned)
                                            <button type="button" class="btn btn-info btn-sm px-3 rounded shadow-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#lendingDetailModal"
                                                    data-id="{{ $lending->id }}"
                                                    data-item="{{ $lending->item->name }}"
                                                    data-total="{{ $lending->total_lent }}"
                                                    data-name="{{ $lending->name }}"
                                                    data-ket="{{ $lending->keterangan ?? '-' }}"
                                                    data-date="{{ \Carbon\Carbon::parse($lending->date)->format('d F Y, H:i') }}"
                                                    data-return-date="{{ $lending->return_date ? \Carbon\Carbon::parse($lending->return_date)->format('d F Y, H:i') : '-' }}"
                                                    data-user="{{ $lending->user_name }}">Detail</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">No lending data available.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    console.log('Modal script loaded');
    var modal = document.getElementById('lendingDetailModal');
    if (modal) {
        modal.addEventListener('show.bs.modal', function (event) {
            console.log('Modal show event triggered');
            var button = event.relatedTarget;
            if (button) {
                var id = button.getAttribute('data-id') || 'N/A';
                var item = button.getAttribute('data-item') || 'N/A';
                var total = button.getAttribute('data-total') || 'N/A';
                var name_ = button.getAttribute('data-name') || 'N/A';
                var ket = button.getAttribute('data-ket') || 'N/A';
                var date = button.getAttribute('data-date') || 'N/A';
                var returnDate = button.getAttribute('data-return-date') || 'N/A';
                var user = button.getAttribute('data-user') || 'N/A';

                document.getElementById('lendingDetailModalLabel').textContent = 'Detail Peminjaman #' + id;
                document.getElementById('modal-item').textContent = item;
                document.getElementById('modal-total').textContent = total;
                document.getElementById('modal-name').textContent = name_;
                document.getElementById('modal-ket').textContent = ket;
                document.getElementById('modal-date').textContent = date;
                document.getElementById('modal-return-date').textContent = returnDate;
                document.getElementById('modal-user').textContent = user;
            }
        });

        modal.addEventListener('hidden.bs.modal', function () {
            document.getElementById('lendingDetailModalLabel').textContent = 'Detail Peminjaman';
            document.querySelectorAll('[id^="modal-"]').forEach(function(el) {
                el.textContent = '-';
            });
        });
    } else {
        console.error('Modal element not found');
    }
});
</script>
@endpush

<div class="modal fade" id="lendingDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="lendingDetailModalLabel">Detail Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-0">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label>Item:</label>
                        <p id="modal-item">-</p>
                    </div>
                    <div class="col-md-6">
                        <label>Total:</label>
                        <p id="modal-total">-</p>
                    </div>
                    <div class="col-md-6">
                        <label>Name:</label>
                        <p id="modal-name">-</p>
                    </div>
                    <div class="col-md-6">
                        <label>User:</label>
                        <p id="modal-user">-</p>
                    </div>
                    <div class="col-12">
                        <label>Keterangan:</label>
                        <p id="modal-ket">-</p>
                    </div>
                    <div class="col-md-6">
                        <label>Date:</label>
                        <p id="modal-date">-</p>
                    </div>
                    <div class="col-md-6">
                        <label>Return Date:</label>
                        <p id="modal-return-date">-</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
