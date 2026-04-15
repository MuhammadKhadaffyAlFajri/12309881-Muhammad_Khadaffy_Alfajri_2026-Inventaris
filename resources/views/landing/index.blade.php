@extends('layouts.landing')

@section('title', 'Inventaris SMK Wikrama Bogor')

@section('content')

<nav class="navbar py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="fw-semibold fs-5">
            Inventaris
        </div>

        <button class="btn btn-dark px-4" data-bs-toggle="modal" data-bs-target="#loginModal">
            Login
        </button>
    </div>
</nav>

<section class="d-flex align-items-center justify-content-center text-center" style="min-height: 85vh;">
    <div class="container" style="max-width: 700px;">
        
        <h1 class="fw-bold mb-3" style="font-size: 2.8rem;">
            Sistem Inventaris
            <br>
            <span class="text-muted">yang simpel & cepat</span>
        </h1>

        <p class="text-muted mb-4">
            Kelola barang, peminjaman, dan laporan dalam satu sistem yang ringan dan efisien.
        </p>

        <div class="d-flex justify-content-center gap-3 mb-5">
            <button class="btn btn-dark px-4 py-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                Mulai
            </button>


        </div>

        <div id="fitur" class="text-start small text-muted" style="max-width: 400px; margin: auto;">
            <p class="mb-2">✔ Tracking barang real-time</p>
            <p class="mb-2">✔ Peminjaman & pengembalian mudah</p>
            <p class="mb-2">✔ Export laporan Excel</p>
            <p class="mb-0">✔ Role admin & staff</p>
        </div>

    </div>
</section>

{{-- LOGIN MODAL --}}
<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-body p-4">

                <h5 class="mb-4 text-center">Masuk</h5>

                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ url('/login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <input
                            type="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="Email"
                            value="{{ old('email') }}"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <input
                            type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Password"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn btn-dark w-100">
                        Masuk
                    </button>
                </form>

            </div>

        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
body {
    background-color: #f8f9fa;
}

.navbar {
    background: transparent;
}

h1 {
    letter-spacing: -0.5px;
}

.btn-dark {
    border-radius: 8px;
}

.btn-outline-secondary {
    border-radius: 8px;
}

.modal-content {
    border-radius: 12px;
}
</style>
@endpush