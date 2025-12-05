@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Daftar Semua Penjualan</h1>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualan as $item)
                        <tr>
                            <td><strong>{{ $item->no_transaksi }}</strong></td>
                            <td>{{ $item->tanggal->format('d-m-Y H:i') }}</td>
                            <td>{{ $item->user->name }}</td>
                            <td>{{ $item->customer ?? '-' }}</td>
                            <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('admin.penjualan.show', $item) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.penjualan.destroy', $item) }}" class="d-inline" onclick="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data penjualan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $penjualan->links() }}
    </div>
</div>
@endsection
