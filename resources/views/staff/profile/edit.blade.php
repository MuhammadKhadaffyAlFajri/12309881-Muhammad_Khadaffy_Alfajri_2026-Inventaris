@extends('layouts.dashboard')

@section('title', 'Edit Account')

@section('content')
<div class="row">
    <div class="col-12 col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <div class="mb-4">
                    <h5 class="fw-bold mb-1" style="color: #4834d4;">Edit Account Forms</h5>
                    <p class="text-muted small">Please <span class="text-danger">.fill-all</span> input form with right value.</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0" role="alert" style="background-color: #d1e7dd; color: #0f5132;">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('staff.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label fw-medium text-muted small">Name</label>
                        <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" style="border-radius: 8px; border: 1px solid #f1f2f6;">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium text-muted small">Email</label>
                        <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" style="border-radius: 8px; border: 1px solid #f1f2f6;">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium text-muted small">New Password <span class="text-warning small">optional</span></label>
                        <input type="password" name="new_password" class="form-control form-control-lg @error('new_password') is-invalid @enderror" style="border-radius: 8px; border: 1px solid #f1f2f6;">
                        @error('new_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-3 mt-5">
                        <a href="{{ route('staff.dashboard') }}" class="btn btn-secondary px-4 py-2" style="border-radius: 8px; opacity: 0.8;">Cancel</a>
                        <button type="submit" class="btn text-white px-4 py-2" style="background-color: #6c5ce7; border-radius: 8px; border: none; min-width: 120px;">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
