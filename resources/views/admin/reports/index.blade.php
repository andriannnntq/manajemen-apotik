@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Laporan</h1>

    <div class="row">
        <div class="col-md-4">
            <a href="{{ route('admin.reports.penjualan') }}" class="card text-decoration-none">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-shopping-cart text-primary"></i> Laporan Penjualan</h5>
                    <p class="card-text text-muted">Lihat laporan transaksi penjualan</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('admin.reports.stok') }}" class="card text-decoration-none">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-warehouse text-info"></i> Laporan Stok</h5>
                    <p class="card-text text-muted">Lihat status stok obat</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('admin.reports.keuangan') }}" class="card text-decoration-none">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-money-bill text-success"></i> Laporan Keuangan</h5>
                    <p class="card-text text-muted">Analisis keuangan dan pendapatan</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
