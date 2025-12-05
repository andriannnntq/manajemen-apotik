@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Laporan Kasir</h1>

    <div class="row">
        <div class="col-md-6">
            <a href="{{ route('kasir.reports.penjualan') }}" class="card text-decoration-none">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-shopping-cart text-primary"></i> Laporan Penjualan Saya</h5>
                    <p class="card-text text-muted">Lihat riwayat transaksi penjualan Anda</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
