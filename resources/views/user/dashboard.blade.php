@extends('layouts.app')

@section('title', 'Dashboard Penyewa')

@section('content')
<h1 class="mb-4"><i class="bi bi-house"></i> Selamat Datang, {{ auth()->user()->name }}!</h1>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Akun</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Nama:</strong> {{ auth()->user()->name }}</p>
                        <p class="mb-2"><strong>Email:</strong> {{ auth()->user()->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>No. Telepon:</strong> {{ auth()->user()->phone ?? 'Belum diisi' }}</p>
                        <p class="mb-2"><strong>Alamat:</strong> {{ auth()->user()->address ?? 'Belum diisi' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-warning">
            <div class="card-body text-center">
                <h4 class="text-warning mb-2"><i class="bi bi-bag"></i></h4>
                <p class="text-muted mb-2">Penyewaan Aktif</p>
                <h2 class="mb-0">{{ $activeRentals }}</h2>
            </div>
        </div>
    </div>
</div>

<h4 class="mb-3"><i class="bi bi-list"></i> Penyewaan Terbaru</h4>
<div class="row">
    @if($myRentals->count() > 0)
        @foreach($myRentals->take(3) as $rental)
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="card-title">{{ $rental->jacket->name }}</h6>
                            <span class="badge 
                                @if($rental->status === 'Menunggu') bg-warning
                                @elseif($rental->status === 'Disewa') bg-info
                                @elseif($rental->status === 'Dikembalikan') bg-success
                                @endif">
                                {{ $rental->status }}
                            </span>
                        </div>
                        <p class="text-muted small mb-2">
                            <i class="bi bi-calendar"></i> 
                            {{ $rental->rental_date->format('d M Y') }} - {{ $rental->return_date->format('d M Y') }}
                        </p>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-cash"></i> 
                            Rp {{ number_format($rental->total_price, 0, ',', '.') }}
                        </p>
                        <a href="{{ route('user.rentals.show', $rental->id) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-md-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Anda belum memiliki pesanan penyewaan. 
                <a href="{{ route('user.jackets') }}">Lihat katalog jaket</a>
            </div>
        </div>
    @endif
</div>

<div class="mt-4">
    <a href="{{ route('user.jackets') }}" class="btn btn-primary">
        <i class="bi bi-shop"></i> Lihat Semua Jaket
    </a>
    <a href="{{ route('user.myrentals') }}" class="btn btn-outline-primary">
        <i class="bi bi-list"></i> Lihat Semua Pesanan
    </a>
</div>
@endsection
