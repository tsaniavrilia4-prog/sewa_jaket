@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<h1 class="mb-4"><i class="bi bi-bookmark"></i> Pesanan Saya</h1>

@if($rentals->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Jaket</th>
                    <th>Tanggal Sewa</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Total Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rentals as $rental)
                    <tr>
                        <td>{{ $loop->iteration + ($rentals->currentPage() - 1) * $rentals->perPage() }}</td>
                        <td>
                            <strong>{{ $rental->jacket->name }}</strong><br>
                            <small class="text-muted">{{ $rental->jacket->color }} - {{ $rental->jacket->size }}</small>
                        </td>
                        <td>{{ $rental->rental_date->format('d M Y') }}</td>
                        <td>{{ $rental->return_date->format('d M Y') }}</td>
                        <td>
                            @if($rental->status === 'Menunggu')
                                <span class="badge bg-warning">Menunggu</span>
                            @elseif($rental->status === 'Disewa')
                                <span class="badge bg-info">Disewa</span>
                            @elseif($rental->status === 'Dikembalikan')
                                <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </td>
                        <td class="fw-bold text-success">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('user.rentals.show', $rental->id) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            @if($rental->status === 'Menunggu')
                                <a href="{{ route('user.rentals.cancel', $rental->id) }}" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                    <i class="bi bi-trash"></i> Batal
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($rentals->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $rentals->links() }}
        </div>
    @endif
@else
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Anda belum memiliki pesanan penyewaan. 
        <a href="{{ route('user.jackets') }}">Lihat katalog jaket</a>
    </div>
@endif
@endsection
