@extends('layouts.dashboard')

@section('title', 'Edit Category')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-white p-4 border-bottom-0">
                <h5 class="card-title fw-bold text-dark mb-1">Edit Category Forms</h5>
                <p class="card-text text-muted small mb-0">Please <span class="text-danger">fill all</span> input form with right value.</p>
            </div>
            
            <div class="card-body p-4 pt-0">
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="name" class="form-label fw-medium text-dark">Name</label>
                        <input type="text" 
                               class="form-control form-control-lg @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $category->name) }}"
                               placeholder="e.g. Alat Dapur"
                               style="font-size: 0.95rem; border-radius: 8px;">
                        @error('name')
                            <div class="invalid-feedback">
                                The name field is required.
                            </div>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="division_pj" class="form-label fw-medium text-dark">Division PJ</label>
                        <div class="input-group input-group-lg has-validation">
                            <span class="input-group-text bg-light border-end-0" id="basic-addon1" style="border-radius: 8px 0 0 8px;">
                                <i class="bi bi-diagram-2 text-muted"></i>
                            </span>
                            <select class="form-select @error('division_pj') is-invalid @enderror border-start-0" 
                                    id="division_pj" 
                                    name="division_pj"
                                    style="font-size: 0.95rem; border-radius: 0 8px 8px 0;">
                                <option value="" disabled>Select Division PJ</option>
                                <option value="Sarpras" {{ (old('division_pj', $category->division_pj) == 'Sarpras') ? 'selected' : '' }}>Sarpras</option>
                                <option value="Tata Usaha" {{ (old('division_pj', $category->division_pj) == 'Tata Usaha') ? 'selected' : '' }}>Tata Usaha</option>
                                <option value="TeFa" {{ (old('division_pj', $category->division_pj) == 'TeFa') ? 'selected' : '' }}>TeFa</option>
                            </select>
                            @error('division_pj')
                                <div class="invalid-feedback">
                                    The division pj field is required.
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3 mt-4">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary px-4 py-2" style="background-color: #9ca3af; border: none; border-radius: 8px; font-weight: 500;">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2 text-white" style="background-color: #6366f1; border: none; border-radius: 8px; font-weight: 500;">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
