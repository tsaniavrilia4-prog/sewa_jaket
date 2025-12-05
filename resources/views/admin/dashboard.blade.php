@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Dashboard Admin</h1>

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-bag"></i> Total Jaket</h5>
                    <h2 class="card-text">{{ $totalJackets }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people"></i> Total Penyewa</h5>
                    <h2 class="card-text">{{ $totalUsers }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-calendar-check"></i> Total Penyewaan</h5>
                    <h2 class="card-text">{{ $totalRentals }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-hourglass"></i> Sedang Disewa</h5>
                    <h2 class="card-text">{{ $activeRentals }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Akses Cepat</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.jackets.index') }}" class="btn btn-outline-primary w-100 mb-2">
                        <i class="bi bi-bag"></i> Kelola Jaket
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-success w-100 mb-2">
                        <i class="bi bi-people"></i> Kelola Penyewa
                    </a>
                    <a href="{{ route('admin.rentals.index') }}" class="btn btn-outline-warning w-100">
                        <i class="bi bi-calendar-check"></i> Kelola Penyewaan
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Informasi Sistem</h5>
                </div>
                <div class="card-body">
                    <p>
                        <strong>Selamat datang, {{ Auth::user()->name }}!</strong><br>
                        Anda login sebagai Admin pada sistem informasi penyewaan jaket.
                    </p>
                    <p class="mb-0 text-muted">
                        Gunakan menu di samping untuk mengelola data jaket, penyewa, dan penyewaan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
