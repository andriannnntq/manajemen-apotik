@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Detail Penjualan</h1>
        <div>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.penjualan.show', $penjualan) }}" class="btn btn-secondary" onclick="window.location.href = '{{ route('admin.penjualan.print', $penjualan) }}'; return false;">
                    <i class="fas fa-print"></i> Cetak Struk
                </a>
                <a href="{{ route('admin.penjualan.indexAdmin') }}" class="btn btn-secondary">Kembali</a>
            @else
                <a href="{{ route('kasir.penjualan.print', $penjualan) }}" class="btn btn-secondary" target="_blank">
                    <i class="fas fa-print"></i> Cetak Struk
                </a>
                <a href="{{ route('kasir.penjualan.index') }}" class="btn btn-secondary">Kembali</a>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Informasi Transaksi</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th width="200">No. Transaksi</th>
                            <td>{{ $penjualan->no_transaksi }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>{{ $penjualan->tanggal->format('d-m-Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Customer</th>
                            <td>{{ $penjualan->customer ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Kasir</th>
                            <td>{{ $penjualan->user->name }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title">Detail Item</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>Obat</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($penjualan->details as $detail)
                                <tr>
                                    <td>
                                        @if($detail->obat)
                                            {{ $detail->obat->nama }}
                                        @else
                                            <span class="text-danger"><i>[Obat Dihapus]</i></span>
                                        @endif
                                    </td>
                                    <td>{{ $detail->qty }}</td>
                                    <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Ringkasan</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2 d-flex justify-content-between">
                        <span>Jumlah Item:</span>
                        <strong>{{ $penjualan->details->count() }}</strong>
                    </div>
                    <div class="mb-2 d-flex justify-content-between">
                        <span>Total Qty:</span>
                        <strong>{{ $penjualan->details->sum('qty') }}</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fs-5">Total:</span>
                        <strong class="fs-5 text-primary">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection