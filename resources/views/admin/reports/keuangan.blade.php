@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1>Laporan Keuangan</h1>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title text-muted">Total Penjualan</h5>
                    <h2 class="text-primary">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title text-muted">Total HPP</h5>
                    <h2 class="text-warning">Rp {{ number_format($totalHpp, 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title text-muted">Keuntungan</h5>
                    <h2 class="text-success">Rp {{ number_format($totalBeaModifikasi, 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Detail Transaksi</h5>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Total Penjualan</th>
                        <th>HPP</th>
                        <th>Keuntungan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penjualan as $item)
                        @php
                            $hpp = $item->details->sum(function($d) { 
                                if (!$d->obat) return 0;
                                return $d->obat->harga_beli * $d->qty; 
                            });
                            $keuntungan = $item->total - $hpp;
                        @endphp
                        <tr>
                            <td>{{ $item->no_transaksi }}</td>
                            <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                            <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($hpp, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($keuntungan, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
