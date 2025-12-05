@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Dashboard Kasir</h1>

    <!-- Statistics Row -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title text-muted">Penjualan Hari Ini</h5>
                    <h2 class="card-text">Rp {{ number_format($totalPenjualanHariIni, 0, ',', '.') }}</h2>
                    <small class="text-success"><i class="fas fa-arrow-up"></i> {{ $penjualanHariIni }} transaksi</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title text-muted">Stok Rendah</h5>
                    <h2 class="card-text">{{ $obatLowStock }}</h2>
                    <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Perlu pemesanan</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Aksi Cepat</h5>
                    <a href="{{ route('kasir.penjualan.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Buat Penjualan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Obat Populer -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Obat Populer Hari Ini</h5>
                </div>
                <div class="card-body">
                    @if($obatPopulerHariIni->count() > 0)
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama Obat</th>
                                    <th>Qty Terjual</th>
                                    <th>Transaksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($obatPopulerHariIni as $item)
                                    <tr>
                                        <td>{{ $item->nama }}</td>
                                        <td><span class="badge bg-primary">{{ $item->qty }}</span></td>
                                        <td>{{ $item->jumlah_terjual }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">Belum ada transaksi hari ini</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Menu Cepat</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('kasir.penjualan.index') }}" class="btn btn-block btn-outline-primary mb-2 w-100">
                        <i class="fas fa-history"></i> Riwayat Penjualan
                    </a>
                    <a href="{{ route('kasir.obat.index') }}" class="btn btn-block btn-outline-info mb-2 w-100">
                        <i class="fas fa-search"></i> Cek Stok Obat
                    </a>
                    <a href="{{ route('kasir.reports.index') }}" class="btn btn-block btn-outline-secondary w-100">
                        <i class="fas fa-file-pdf"></i> Laporan Penjualan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
