@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1>Detail Mutasi</h1>
        <a href="{{ route('admin.mutasi.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Informasi Mutasi</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th width="200">No. Mutasi</th>
                            <td>{{ $mutasi->no_mutasi }}</td>
                        </tr>
                        <tr>
                            <th>Dari Gudang</th>
                            <td>{{ $mutasi->dari_gudang }}</td>
                        </tr>
                        <tr>
                            <th>Ke Gudang</th>
                            <td>{{ $mutasi->ke_gudang }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>{{ $mutasi->tanggal->format('d-m-Y H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>Admin</th>
                            <td>{{ $mutasi->user->name }}</td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td>{{ $mutasi->keterangan ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title">Detail Obat</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>Obat</th>
                                <th>Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mutasi->details as $detail)
                                <tr>
                                    <td>{{ $detail->obat->nama }}</td>
                                    <td>{{ $detail->qty }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
