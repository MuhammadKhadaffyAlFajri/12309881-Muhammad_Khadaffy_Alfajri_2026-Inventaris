@extends('layouts.dashboard')

@section('title', 'Edit User')

@section('content')
<div class="row w-75 mx-auto mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-lg" style="border-radius: 20px; background: linear-gradient(to bottom right, #ffffff, #fdfdff);">
            <div class="card-body p-4 p-md-5">
                <div class="mb-4">
                    <h5 class="fw-bold mb-1" style="color: #4834d4;">Edit User: {{ $user->name }}</h5>
                    <p class="text-muted small">Update user profile. Leave password blank if you don't want to change it.</p>
                </div>

                <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold text-secondary small">Full Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" style="border-radius: 10px; padding: 12px 15px; border: 1px solid #e2e8f0;">
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold text-secondary small">Email Address</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" style="border-radius: 10px; padding: 12px 15px; border: 1px solid #e2e8f0;">
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small">New Password <span class="text-muted fw-normal">(Optional)</span></label>
                        <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" placeholder="••••••••" style="border-radius: 10px; padding: 12px 15px; border: 1px solid #e2e8f0;">
                        <div class="small text-muted mt-2">Jika diisi, status password akan berubah menjadi "Changed".</div>
                        @error('new_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="p-3 mb-5 border-0 rounded-4" style="background-color: #f1f2ff;">
                        <div class="d-flex gap-3">
                            <i class="bi bi-shield-lock-fill text-primary"></i>
                            <div class="small">
                                <span class="fw-bold mb-1 d-block">Current Role: {{ ucfirst($user->role) }}</span>
                                <span class="text-muted">Untuk mengubah Role silakan hubungi pengelola database utama atau hapus dan buat ulang akun terkait.</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.users.index', ['role' => $user->role]) }}" class="btn text-white bg-secondary bg-opacity-75 px-5 rounded-pill shadow-sm">Cancel</a>
                        <button type="submit" class="btn text-white px-5 rounded-pill shadow-lg" style="background: linear-gradient(135deg, #4834d4 0%, #686de0 100%); border: none;">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
