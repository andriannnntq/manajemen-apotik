@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Manajemen Mutasi Stok</h1>
        <a href="{{ route('admin.mutasi.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Buat Mutasi
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. Mutasi</th>
                        <th>Tanggal</th>
                        <th>Dari</th>
                        <th>Ke</th>
                        <th>Admin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mutasi as $item)
                        <tr>
                            <td><strong>{{ $item->no_mutasi }}</strong></td>
                            <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                            <td>{{ $item->dari_gudang }}</td>
                            <td>{{ $item->ke_gudang }}</td>
                            <td>{{ $item->user->name }}</td>
                            <td>
                                <a href="{{ route('admin.mutasi.show', $item) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.mutasi.destroy', $item) }}" class="d-inline" onclick="return confirm('Yakin ingin menghapus?')">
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
                            <td colspan="6" class="text-center">Tidak ada data mutasi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $mutasi->links() }}
    </div>
</div>
@endsection
