@extends('layouts.app')

@section('title', 'Data Penyewaan')

@section('content')
<h1 class="mb-4"><i class="bi bi-calendar-check"></i> Data Penyewaan</h1>

@if($rentals->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Penyewa</th>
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
                            <strong>{{ $rental->user->name }}</strong><br>
                            <small class="text-muted">{{ $rental->user->email }}</small>
                        </td>
                        <td>{{ $rental->jacket->name }}</td>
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
                            <a href="{{ route('admin.rentals.show', $rental->id) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            <form method="POST" action="{{ route('admin.rentals.destroy', $rental->id) }}" 
                                  style="display: inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus data penyewaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($rentals->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $rentals->links() }}
        </div>
    @endif
@else
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Belum ada data penyewaan.
    </div>
@endif
@endsection
