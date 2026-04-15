@extends('layouts.dashboard')

@section('title', 'Add New Lending')

@section('content')
<div class="row">
    <div class="col-12 col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="card-title fw-bold mb-4">Lending Form</h5>
                <p class="text-muted small mb-4">Please <span class="text-primary">fill out</span> input form with right value.</p>

                @if(session('error'))
                    <div class="alert alert-danger border-0 mb-4" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('staff.lendings.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="form-label text-muted small fw-medium">Name</label>
                        <input type="text" name="name" id="name" class="form-control form-control-lg border-opacity-25 @error('name') is-invalid @enderror" placeholder="Name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="date" class="form-label text-muted small fw-medium">Date</label>
                        <input type="datetime-local" 
                            name="date" 
                            id="date" 
                            class="form-control form-control-lg border-opacity-25 @error('date') is-invalid @enderror" 
                            required 
                            step="60">
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="items-container">
                        <div class="item-row mb-4 p-3 bg-light rounded position-relative">
                            <div class="row g-3">
                                <div class="col-md-6 text-item-field">
                                    <label class="form-label text-muted small fw-medium">Item</label>
                                    <select name="items[0][id]" class="form-select select2-item" required>
                                        <option value="" disabled selected>-- Pilih Item --</option>
                                        @foreach($items as $item)
                                            <option value="{{ $item->id }}" data-available="{{ $item->available }}">{{ $item->name }} (Available: {{ $item->available }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 text-item-field">
                                    <label class="form-label text-muted small fw-medium">Total</label>
                                    <input type="number" name="items[0][total_lent]" class="form-control item-total" placeholder="100" min="1" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted small fw-medium">Ket.</label>
                                    <textarea name="items[0][keterangan]" class="form-control" rows="2" placeholder="Ket."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4 mt-2">
                        <button type="button" id="add-more" class="btn btn-link p-0 text-decoration-none d-flex align-items-center gap-2">
                            <i class="bi bi-plus-lg"></i> More
                        </button>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn text-white px-4 rounded shadow-sm" style="background-color: #6f42c1;">Submit</button>
                        <a href="{{ route('staff.lendings.index') }}" class="btn btn-light border px-4 rounded shadow-sm">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let itemIndex = 1;
    const addMoreBtn = document.getElementById('add-more');
    const itemsContainer = document.getElementById('items-container');

    addMoreBtn.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'item-row mb-4 p-3 bg-light rounded position-relative';
        row.innerHTML = `
            <button type="button" class="btn-close position-absolute top-0 end-0 m-2 remove-item" aria-label="Close"></button>
            <div class="row g-3">
                <div class="col-md-6 text-item-field">
                    <label class="form-label text-muted small fw-medium">Item</label>
                    <select name="items[${itemIndex}][id]" class="form-select select2-item" required>
                        <option value="" disabled selected>-- Pilih Item --</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}" data-available="{{ $item->available }}">{{ $item->name }} (Available: {{ $item->available }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 text-item-field">
                    <label class="form-label text-muted small fw-medium">Total</label>
                    <input type="number" name="items[${itemIndex}][total_lent]" class="form-control item-total" placeholder="100" min="1" required>
                </div>
                <div class="col-12">
                    <label class="form-label text-muted small fw-medium">Ket.</label>
                    <textarea name="items[${itemIndex}][keterangan]" class="form-control" rows="2" placeholder="Ket."></textarea>
                </div>
            </div>
        `;
        itemsContainer.appendChild(row);
        itemIndex++;
    });

    itemsContainer.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-item')) {
            e.target.closest('.item-row').remove();
        }
    });

    // Validation for available items
    itemsContainer.addEventListener('input', (e) => {
        if (e.target.classList.contains('item-total') || e.target.classList.contains('select2-item')) {
            const row = e.target.closest('.item-row');
            const select = row.querySelector('.select2-item');
            const totalInput = row.querySelector('.item-total');

            if (select.value && totalInput.value) {
                const selectedOption = select.options[select.selectedIndex];
                const available = parseInt(selectedOption.getAttribute('data-available'));
                const requested = parseInt(totalInput.value);

                // Clear previous alerts in this row
                const existingAlert = row.querySelector('.stock-alert');
                if (existingAlert) existingAlert.remove();

                if (requested > available) {
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-danger border-0 mt-3 mb-0 py-2 small stock-alert';
                    alert.textContent = 'Total lent more than available!';
                    row.appendChild(alert);
                    totalInput.classList.add('is-invalid');
                } else {
                    totalInput.classList.remove('is-invalid');
                }
            }
        }
    });

    // Set waktu sekarang sesuai lokal (WIB user)
document.addEventListener('DOMContentLoaded', function () {
    const now = new Date();

    // Format ke YYYY-MM-DDTHH:MM
    const formatted = now.getFullYear() + '-' +
        String(now.getMonth() + 1).padStart(2, '0') + '-' +
        String(now.getDate()).padStart(2, '0') + 'T' +
        String(now.getHours()).padStart(2, '0') + ':' +
        String(now.getMinutes()).padStart(2, '0');

    document.getElementById('date').value = formatted;
});

</script>
@endpush
@endsection
