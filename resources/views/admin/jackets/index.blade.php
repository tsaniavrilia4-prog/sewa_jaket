@extends('layouts.app')

@section('title', 'Data Jaket')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Data Jaket</h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.jackets.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Jaket
            </a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Ukuran</th>
                        <th>Warna</th>
                        <th>Stok</th>
                        <th>Harga Sewa/Hari</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jackets as $jacket)
                        <tr>
                            <td>{{ ($jackets->currentPage()-1) * $jackets->perPage() + $loop->iteration }}</td>
                            <td>{{ $jacket->name }}</td>
                            <td>{{ $jacket->size }}</td>
                            <td>{{ $jacket->color }}</td>
                            <td>
                                <span class="badge {{ $jacket->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $jacket->stock }}
                                </span>
                            </td>
                            <td>Rp {{ number_format($jacket->rental_price, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('admin.jackets.edit', $jacket->id) }}" class="btn btn-sm btn-warning btn-action">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.jackets.destroy', $jacket->id) }}" method="GET" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger btn-action">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-3">Tidak ada data jaket</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $jackets->links() }}
    </div>
</div>
@endsection
