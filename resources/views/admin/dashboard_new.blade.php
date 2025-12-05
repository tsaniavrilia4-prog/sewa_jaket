@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard Admin</h1>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Jaket</p>
                        <h3 class="mb-0">{{ $totalJackets }}</h3>
                    </div>
                    <div style="font-size: 2rem; color: #3498db;">
                        <i class="bi bi-bag"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stats-card" style="border-left-color: #27ae60;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Penyewa</p>
                        <h3 class="mb-0">{{ $totalUsers }}</h3>
                    </div>
                    <div style="font-size: 2rem; color: #27ae60;">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stats-card" style="border-left-color: #f39c12;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Penyewaan</p>
                        <h3 class="mb-0">{{ $totalRentals }}</h3>
                    </div>
                    <div style="font-size: 2rem; color: #f39c12;">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stats-card" style="border-left-color: #e74c3c;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Sedang Disewa</p>
                        <h3 class="mb-0">{{ $activeRentals }}</h3>
                    </div>
                    <div style="font-size: 2rem; color: #e74c3c;">
                        <i class="bi bi-arrow-right-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Access -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Akses Cepat</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="{{ route('admin.jackets.create') }}" class="btn btn-outline-primary w-100">
                            <i class="bi bi-plus"></i> Tambah Jaket
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-outline-success w-100">
                            <i class="bi bi-plus"></i> Tambah Penyewa
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.jackets.index') }}" class="btn btn-outline-info w-100">
                            <i class="bi bi-eye"></i> Lihat Jaket
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.rentals.index') }}" class="btn btn-outline-warning w-100">
                            <i class="bi bi-eye"></i> Lihat Penyewaan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
