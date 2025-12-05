@extends('layouts.app')

@section('title', $jacket->name)

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('user.jackets') }}">Katalog</a></li>
        <li class="breadcrumb-item active">{{ $jacket->name }}</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-6">
        <div class="jacket-img bg-light mb-3" style="height: 400px;">
            @if($jacket->photo)
                <img src="{{ asset('storage/' . $jacket->photo) }}" alt="{{ $jacket->name }}" class="img-fluid" style="height: 100%; object-fit: cover; width: 100%;">
            @else
                <i class="bi bi-bag" style="font-size: 5rem;"></i>
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <h1 class="mb-2">{{ $jacket->name }}</h1>

        <div class="mb-3">
            <span class="badge bg-secondary me-2">{{ $jacket->size }}</span>
            <span class="badge" style="background-color: {{ $jacket->color }}; color: white;">
                {{ $jacket->color }}
            </span>
        </div>

        <div class="alert alert-info">
            <strong>Stok Tersedia:</strong> {{ $jacket->stock }} unit
        </div>

        <h3 class="text-success mb-3">
            Rp {{ number_format($jacket->rental_price, 0, ',', '.') }}
            <small class="text-muted">/hari</small>
        </h3>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Deskripsi</h5>
            </div>
            <div class="card-body">
                <p>{{ $jacket->description ?? 'Tidak ada deskripsi' }}</p>
            </div>
        </div>

        @if($jacket->stock > 0)
            <a href="{{ route('user.rentals.create', $jacket->id) }}" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-cart-plus"></i> Pesan Sekarang
            </a>
        @else
            <button class="btn btn-secondary btn-lg w-100" disabled>
                <i class="bi bi-x-circle"></i> Stok Habis
            </button>
        @endif

        <a href="{{ route('user.jackets') }}" class="btn btn-outline-secondary btn-lg w-100 mt-2">
            <i class="bi bi-arrow-left"></i> Kembali ke Katalog
        </a>
    </div>
</div>
@endsection
