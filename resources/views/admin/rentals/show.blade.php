@extends('layouts.app')

@section('title', 'Detail Penyewaan')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.rentals.index') }}">Data Penyewaan</a></li>
        <li class="breadcrumb-item active">Detail</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Detail Penyewaan</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6>Status Penyewaan</h6>
                        <p>
                            @if($rental->status === 'Menunggu')
                                <span class="badge bg-warning">Menunggu Konfirmasi</span>
                            @elseif($rental->status === 'Disewa')
                                <span class="badge bg-info">Sedang Disewa</span>
                            @elseif($rental->status === 'Dikembalikan')
                                <span class="badge bg-success">Sudah Dikembalikan</span>
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6>ID Penyewaan</h6>
                        <p><code>#{{ $rental->id }}</code></p>
                    </div>
                </div>
                <hr>

                <!-- Penyewa Info -->
                <h6 class="mb-3">Informasi Penyewa</h6>
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Nama:</strong> {{ $rental->user->name }}</p>
                        <p class="mb-2"><strong>Email:</strong> {{ $rental->user->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Telepon:</strong> {{ $rental->user->phone ?? 'Tidak tersedia' }}</p>
                        <p class="mb-2"><strong>Alamat:</strong> {{ $rental->user->address ?? 'Tidak tersedia' }}</p>
                    </div>
                </div>
                <hr>

                <!-- Jaket Info -->
                <h6 class="mb-3">Informasi Jaket</h6>
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Nama Jaket:</strong> {{ $rental->jacket->name }}</p>
                        <p class="mb-2"><strong>Ukuran:</strong> {{ $rental->jacket->size }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Warna:</strong> {{ $rental->jacket->color }}</p>
                        <p class="mb-2"><strong>Harga Sewa:</strong> Rp {{ number_format($rental->jacket->rental_price, 0, ',', '.') }}/hari</p>
                    </div>
                </div>
                <hr>

                <!-- Tanggal Sewa -->
                <h6 class="mb-3">Periode Sewa</h6>
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Tanggal Sewa:</strong> {{ $rental->rental_date->format('d F Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Tanggal Kembali:</strong> {{ $rental->return_date->format('d F Y') }}</p>
                    </div>
                </div>
                <hr>

                <!-- Harga -->
                <h6 class="mb-3">Ringkasan Harga</h6>
                <div class="row">
                    <div class="col-md-8">
                        <p class="mb-2">Durasi Sewa</p>
                        <p class="mb-2">Harga per Hari</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <p class="mb-2"><strong>{{ $rental->return_date->diffInDays($rental->rental_date) }} hari</strong></p>
                        <p class="mb-2"><strong>Rp {{ number_format($rental->jacket->rental_price, 0, ',', '.') }}</strong></p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-8">
                        <h5>Total Harga</h5>
                    </div>
                    <div class="col-md-4 text-end">
                        <h5 class="text-success">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Ubah Status</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.rentals.updateStatus', $rental->id) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="status" class="form-label"><strong>Status Penyewaan</strong></label>
                        <select class="form-select" id="status" name="status">
                            <option value="Menunggu" @selected($rental->status === 'Menunggu')>Menunggu Konfirmasi</option>
                            <option value="Disewa" @selected($rental->status === 'Disewa')>Sedang Disewa</option>
                            <option value="Dikembalikan" @selected($rental->status === 'Dikembalikan')>Sudah Dikembalikan</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check"></i> Update Status
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-body">
                <a href="{{ route('admin.rentals.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
