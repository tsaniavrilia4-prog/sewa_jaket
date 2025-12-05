@extends('layouts.app')

@section('title', 'Pesan Jaket')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('user.jackets') }}">Katalog</a></li>
        <li class="breadcrumb-item"><a href="{{ route('user.jackets.show', $jacket->id) }}">{{ $jacket->name }}</a></li>
        <li class="breadcrumb-item active">Pesan Jaket</li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-cart-plus"></i> Form Pemesanan</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('user.rentals.store') }}">
                    @csrf

                    <!-- Jaket Info -->
                    <div class="mb-4 p-3 bg-light rounded">
                        <h6 class="mb-3"><strong>Detail Jaket</strong></h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1">
                                    <strong>Nama:</strong> {{ $jacket->name }}
                                </p>
                                <p class="mb-1">
                                    <strong>Ukuran:</strong> {{ $jacket->size }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1">
                                    <strong>Warna:</strong> {{ $jacket->color }}
                                </p>
                                <p class="mb-1">
                                    <strong>Harga:</strong> Rp {{ number_format($jacket->rental_price, 0, ',', '.') }}/hari
                                </p>
                            </div>
                        </div>
                        <input type="hidden" name="jacket_id" value="{{ $jacket->id }}">
                    </div>

                    <!-- Rental Dates -->
                    <div class="mb-3">
                        <label for="rental_date" class="form-label"><strong>Tanggal Sewa</strong></label>
                        <input type="date" class="form-control @error('rental_date') is-invalid @enderror" 
                               id="rental_date" name="rental_date" value="{{ old('rental_date') }}" 
                               min="{{ date('Y-m-d') }}" required onchange="calculatePrice()">
                        @error('rental_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="return_date" class="form-label"><strong>Tanggal Kembali</strong></label>
                        <input type="date" class="form-control @error('return_date') is-invalid @enderror" 
                               id="return_date" name="return_date" value="{{ old('return_date') }}" 
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}" required onchange="calculatePrice()">
                        @error('return_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Price Calculation -->
                    <div class="mb-4 p-3 bg-light rounded">
                        <h6 class="mb-3"><strong>Ringkasan Harga</strong></h6>
                        <div class="row mb-2">
                            <div class="col-6">Durasi Sewa (hari)</div>
                            <div class="col-6 text-end"><span id="duration">0</span> hari</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">Harga per Hari</div>
                            <div class="col-6 text-end">Rp {{ number_format($jacket->rental_price, 0, ',', '.') }}</div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-6"><strong>Total Harga</strong></div>
                            <div class="col-6 text-end">
                                <h5 class="text-success mb-0">Rp <span id="totalPrice">0</span></h5>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-check"></i> Konfirmasi Pemesanan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Penting</h5>
            </div>
            <div class="card-body">
                <p class="mb-3">Sebelum melakukan pemesanan, pastikan Anda telah membaca dan menyetujui:</p>
                <ul class="small">
                    <li>Syarat dan ketentuan penyewaan</li>
                    <li>Kebijakan pembatalan</li>
                    <li>Tanggung jawab atas kerusakan barang</li>
                </ul>
                <div class="alert alert-warning small mt-3">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Catatan:</strong> Pesanan Anda akan menunggu konfirmasi dari admin sebelum jaket dapat diambil.
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const rentalPrice = {{ $jacket->rental_price }};

    function calculatePrice() {
        const rentalDate = new Date(document.getElementById('rental_date').value);
        const returnDate = new Date(document.getElementById('return_date').value);

        if (rentalDate && returnDate && returnDate > rentalDate) {
            const duration = Math.ceil((returnDate - rentalDate) / (1000 * 60 * 60 * 24));
            const totalPrice = duration * rentalPrice;

            document.getElementById('duration').textContent = duration;
            document.getElementById('totalPrice').textContent = totalPrice.toLocaleString('id-ID');
        }
    }
</script>
@endpush
@endsection
