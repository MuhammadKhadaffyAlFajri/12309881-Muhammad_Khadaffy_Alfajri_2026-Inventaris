@extends('layouts.dashboard')

@section('title', 'Staff Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="card-title fw-bold">Staff Overview</h5>
                <p class="card-text text-muted">Manage lending activities and view item statuses.</p>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded border border-start border-4 border-warning">
                            <h6 class="text-muted mb-1">Active Lending</h6>
                            <h3 class="fw-bold mb-0">0</h3>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded border border-start border-4 border-info">
                            <h6 class="text-muted mb-1">Items Available</h6>
                            <h3 class="fw-bold mb-0">210</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
