@extends('layouts.app')

@section('title', 'Katalog Jaket')

@section('content')
<h1 class="mb-4"><i class="bi bi-shop"></i> Katalog Jaket</h1>

<div class="row mb-4">
    <div class="col-md-12">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari jaket...">
            </div>
            <div class="col-md-3">
                <select name="size" class="form-select">
                    <option value="">Semua Ukuran</option>
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                    <option value="XXL">XXL</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    @if($jackets->count() > 0)
        @foreach($jackets as $jacket)
            <div class="col-md-4 mb-4">
                <div class="card jacket-card">
                    <div class="jacket-img bg-light">
                        @if($jacket->photo)
                            <img src="{{ asset('storage/' . $jacket->photo) }}" alt="{{ $jacket->name }}" class="img-fluid" style="height: 200px; object-fit: cover;">
                        @else
                            <i class="bi bi-bag"></i>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $jacket->name }}</h5>
                        <p class="text-muted small mb-2">
                            <span class="badge bg-secondary">{{ $jacket->size }}</span>
                            <span class="badge" style="background-color: {{ $jacket->color }}; color: white;">
                                {{ $jacket->color }}
                            </span>
                        </p>
                        <p class="card-text small">{{ Str::limit($jacket->description, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-0 text-success fw-bold">
                                    Rp {{ number_format($jacket->rental_price, 0, ',', '.') }}/hari
                                </p>
                                <small class="text-muted">Stok: {{ $jacket->stock }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="{{ route('user.jackets.show', $jacket->id) }}" class="btn btn-sm btn-primary w-100">
                            <i class="bi bi-eye"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-md-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Tidak ada jaket yang tersedia.
            </div>
        </div>
    @endif
</div>

<!-- Pagination -->
@if($jackets->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $jackets->links() }}
    </div>
@endif
@endsection
