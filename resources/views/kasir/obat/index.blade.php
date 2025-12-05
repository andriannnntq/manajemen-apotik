@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Cek Stok Obat</h1>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga Jual</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($obat as $item)
                        <tr>
                            <td><strong>{{ $item->kode }}</strong></td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->kategori ?? '-' }}</td>
                            <td>
                                @if($item->stok <= $item->min_stok)
                                    <span class="badge bg-warning">{{ $item->stok }} {{ $item->satuan }}</span>
                                @else
                                    <span class="badge bg-success">{{ $item->stok }} {{ $item->satuan }}</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                            <td>
                                @if($item->stok <= $item->min_stok)
                                    <span class="badge bg-warning">RENDAH</span>
                                @else
                                    <span class="badge bg-success">TERSEDIA</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada obat yang tersedia</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $obat->links() }}
    </div>
</div>
@endsection
