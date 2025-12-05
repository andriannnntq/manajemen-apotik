@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1>Detail Obat</h1>
        <a href="{{ route('admin.obat.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <th width="200">Kode</th>
                            <td>{{ $obat->kode }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $obat->nama }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $obat->kategori ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Satuan</th>
                            <td>{{ $obat->satuan }}</td>
                        </tr>
                        <tr>
                            <th>Harga Beli</th>
                            <td>Rp {{ number_format($obat->harga_beli, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Harga Jual</th>
                            <td>Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Margin</th>
                            <td>Rp {{ number_format($obat->harga_jual - $obat->harga_beli, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Stok</th>
                            <td>
                                @if($obat->stok <= $obat->min_stok)
                                    <span class="badge bg-warning">{{ $obat->stok }}</span>
                                @else
                                    <span class="badge bg-success">{{ $obat->stok }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Stok Minimal</th>
                            <td>{{ $obat->min_stok }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Expired</th>
                            <td>
                                @if($obat->expiry_date)
                                    @if($obat->expiry_date < now())
                                        <span class="badge bg-danger">{{ $obat->expiry_date->format('d-m-Y') }} (EXPIRED)</span>
                                    @else
                                        {{ $obat->expiry_date->format('d-m-Y') }}
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td>{{ $obat->keterangan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Dibuat</th>
                            <td>{{ $obat->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Diubah</th>
                            <td>{{ $obat->updated_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('admin.obat.edit', $obat) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form method="POST" action="{{ route('admin.obat.destroy', $obat) }}" class="d-inline" onclick="return confirm('Yakin ingin menghapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
