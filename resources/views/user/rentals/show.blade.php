@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('user.myrentals') }}">Pesanan Saya</a></li>
        <li class="breadcrumb-item active">Detail Pesanan</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Detail Pesanan</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6>Status Pesanan</h6>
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
                        <h6>ID Pesanan</h6>
                        <p><code>#{{ $rental->id }}</code></p>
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

                @if($rental->notes)
                    <hr>
                    <h6>Catatan</h6>
                    <p>{{ $rental->notes }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Timeline</h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <p class="small"><strong>Pesanan Dibuat</strong></p>
                            <p class="small text-muted">{{ $rental->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>

                    @if($rental->status !== 'Menunggu')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <p class="small"><strong>Pesanan Disetujui</strong></p>
                                <p class="small text-muted">{{ $rental->updated_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    @endif

                    @if($rental->status === 'Dikembalikan')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <p class="small"><strong>Jaket Dikembalikan</strong></p>
                                <p class="small text-muted">{{ $rental->updated_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <a href="{{ route('user.myrentals') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-arrow-left"></i> Kembali ke Pesanan Saya
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline-item {
        position: relative;
        padding-bottom: 20px;
    }

    .timeline-marker {
        position: absolute;
        left: -30px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        top: 5px;
    }

    .timeline-item:not(:last-child)::before {
        content: '';
        position: absolute;
        left: -24px;
        top: 17px;
        width: 2px;
        height: 30px;
        background-color: #dee2e6;
    }
</style>
@endsection
