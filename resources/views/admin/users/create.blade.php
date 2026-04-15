@extends('layouts.dashboard')

@section('title', 'Create User')

@section('content')
<div class="row w-75 mx-auto mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-lg" style="border-radius: 20px; background: linear-gradient(to bottom right, #ffffff, #fdfdff);">
            <div class="card-body p-4 p-md-5">
                <div class="mb-4">
                    <h5 class="fw-bold mb-1" style="color: #4834d4;">Create New User</h5>
                    <p class="text-muted small">Fill user details. Password will be generated automatically based on email pattern.</p>
                </div>

                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold text-secondary small">Full Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="John Doe" value="{{ old('name') }}" style="border-radius: 10px; padding: 12px 15px; border: 1px solid #e2e8f0;">
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold text-secondary small">Email Address</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="john@example.com" value="{{ old('email') }}" style="border-radius: 10px; padding: 12px 15px; border: 1px solid #e2e8f0;">
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small">Role</label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror" style="border-radius: 10px; padding: 12px 15px; border: 1px solid #e2e8f0;">
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Operator (Staff)</option>
                        </select>
                        @error('role')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p-3 mb-5 border-0 rounded-4" style="background-color: #f1f2ff; border-left: 5px solid #4834d4 !important;">
                        <div class="d-flex gap-3">
                            <i class="bi bi-info-circle-fill text-primary mt-1"></i>
                            <p class="mb-0 small text-muted">
                                <strong>Info:</strong> Password default akan dibuat dengan pola: <br>
                                <span class="badge bg-white text-dark mt-1">4 Karakter Email + ID User</span>
                            </p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.users.index') }}" class="btn text-white bg-secondary bg-opacity-75 px-5 rounded-pill shadow-sm">Cancel</a>
                        <button type="submit" class="btn text-white px-5 rounded-pill shadow-lg" style="background: linear-gradient(135deg, #4834d4 0%, #686de0 100%); border: none;">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
