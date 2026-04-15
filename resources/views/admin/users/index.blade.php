@extends('layouts.dashboard')

@section('title', 'User Management - ' . ucfirst($role))

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="fw-bold mb-1" style="color: #274092;">Users Table ({{ ucfirst($role) }})</h5>
                        <p class="text-muted mb-0 small">Manage your application's {{ $role }} accounts.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.users.export', ['role' => $role]) }}" class="btn text-white px-4 shadow-sm" style="background-color: #6c5ce7; border-radius: 8px;">Export Excel</a>
                        <a href="{{ route('admin.users.create') }}" class="btn btn-success text-white px-4 shadow-sm" style="background-radius: 8px;"><i class="bi bi-plus-lg"></i> Add</a>
                    </div>
                </div>

                <!-- Role Switcher -->
                <div class="mb-4 d-flex gap-2">
                    <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="btn btn-sm {{ $role == 'admin' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">Admin List</a>
                    <a href="{{ route('admin.users.index', ['role' => 'staff']) }}" class="btn btn-sm {{ $role == 'staff' ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-4">Operator List</a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4" role="alert" style="background-color: #d1f7e9; color: #0e6245; border-radius: 10px;">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        @if(session('generated_password'))
                            <div class="mt-2 p-2 bg-white rounded border border-success border-opacity-25">
                                <strong>Password Baru:</strong> <code class="fs-5">{{ session('generated_password') }}</code>
                                <div class="small text-muted mt-1">(Silakan simpan password ini dengan aman)</div>
                            </div>
                        @endif
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color: #f8fafc;">
                            <tr>
                                <th class="py-3 ps-4 border-0 text-secondary small fw-bold">#</th>
                                <th class="py-3 border-0 text-secondary small fw-bold">NAME</th>
                                <th class="py-3 border-0 text-secondary small fw-bold">EMAIL</th>
                                <th class="py-3 border-0 text-secondary small fw-bold text-center">STATUS PASSWORD</th>
                                <th class="py-3 pe-4 border-0 text-secondary small fw-bold text-center">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr style="transition: all 0.2s;">
                                <td class="ps-4 py-3">{{ $loop->iteration }}</td>
                                <td class="py-3 fw-medium" style="color: #2d3436;">{{ $user->name }}</td>
                                <td class="py-3 text-muted small">{{ $user->email }}</td>
                                <td class="py-3 text-center">
                                    @if($user->is_password_changed)
                                        <span class="badge rounded-pill fw-normal px-3 py-2" style="background-color: #e0f2fe; color: #0369a1;">Changed</span>
                                    @else
                                        <span class="badge rounded-pill fw-normal px-3 py-2" style="background-color: #fef3c7; color: #92400e;">Original</span>
                                    @endif
                                </td>
                                <td class="pe-4 py-3 text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm text-white px-3 shadow-sm" style="background-color: #7952b3; border-radius: 6px;">Edit</a>
                                        
                                        @if($user->role == 'staff' || $user->id != auth()->id())
                                        <form action="{{ route('admin.users.reset', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Reset password ke aturan awal?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-warning px-3" style="border-radius: 6px;">Reset</button>
                                        </form>
                                        @endif

                                        @if($user->id != auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-3" style="border-radius: 6px;">Delete</button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">No users found.</td>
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

@push('styles')
<style>
    .table tbody tr:hover {
        background-color: #f1f5f9 !important;
        transform: translateY(-1px);
    }
    .btn {
        font-weight: 500;
        letter-spacing: 0.3px;
    }
</style>
@endpush
