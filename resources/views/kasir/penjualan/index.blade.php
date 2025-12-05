@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Daftar Penjualan Hari Ini</h1>
        <a href="{{ route('kasir.penjualan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Buat Penjualan
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Waktu</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualan as $item)
                        <tr>
                            <td><strong>{{ $item->no_transaksi }}</strong></td>
                            <td>{{ $item->created_at->format('H:i:s') }}</td>
                            <td>{{ $item->customer ?? '-' }}</td>
                            <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('kasir.penjualan.show', $item) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                                <a href="{{ route('kasir.penjualan.print', $item) }}" class="btn btn-sm btn-secondary" target="_blank">
                                    <i class="fas fa-print"></i> Cetak
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada penjualan hari ini</td>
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
