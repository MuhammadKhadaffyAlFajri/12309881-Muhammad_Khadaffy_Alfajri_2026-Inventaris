@extends('layouts.dashboard')

@section('title', 'Edit Item')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 5px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #86b7fe;
        outline: 0;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
</style>
@endpush

@section('content')
<div class="row w-75 mx-auto mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 p-md-5">
                <h5 class="fw-bold mb-1">Edit Item Forms</h5>
                <p class="text-muted small mb-4">Please fill all input form with right value.</p>

                <form action="{{ route('admin.items.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small">Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $item->name) }}">
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small">Category</label>
                        <select name="category_id" class="form-select select2 @error('category_id') is-invalid @enderror">
                            <option value="">Pilih Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small">Total</label>
                        <div class="input-group">
                            <input type="number" name="total" class="form-control border-end-0 @error('total') is-invalid @enderror" value="{{ old('total', $item->total) }}">
                            <span class="input-group-text bg-light text-muted border-start-0">item</span>
                        </div>
                        @error('total')
                            <div class="text-danger small mt-1" style="display:block;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small">
                            New Broke Item <span class="text-warning">(currently: {{ $item->repair }})</span>
                        </label>
                        <div class="input-group">
                            <input type="number" name="new_broke_item" class="form-control border-end-0 @error('new_broke_item') is-invalid @enderror" value="{{ old('new_broke_item') }}" min="0">
                            <span class="input-group-text bg-light text-muted border-start-0">item</span>
                        </div>
                        @error('new_broke_item')
                            <div class="text-danger small mt-1" style="display:block;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-5">
                        <a href="{{ route('admin.items.index') }}" class="btn text-white bg-secondary bg-opacity-75 px-4 rounded-2">Cancel</a>
                        <button type="submit" class="btn text-white px-4 rounded-2" style="background-color: #7952b3;">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
        });
    });
</script>
@endpush
