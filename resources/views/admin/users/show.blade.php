@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail User</h5>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Nama</label>
                                <p class="form-control-plaintext fs-5">{{ $user->name }}</p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Email</label>
                                <p class="form-control-plaintext fs-5">{{ $user->email }}</p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Role</label>
                                <p class="form-control-plaintext">
                                    <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'info' }} fs-6">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Status Akun</label>
                                <p class="form-control-plaintext">
                                    <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }} fs-6">
                                        {{ $user->is_active ? '✓ Aktif' : '✗ Nonaktif' }}
                                    </span>
                                </p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Terdaftar Sejak</label>
                                <p class="form-control-plaintext fs-5">
                                    {{ $user->created_at->format('d M Y H:i') }}
                                </p>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Terakhir Diupdate</label>
                                <p class="form-control-plaintext fs-5">
                                    {{ $user->updated_at->format('d M Y H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Section -->
                    @if($user->role === 'kasir')
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h6 class="fw-bold mb-3">📊 Statistik Penjualan</h6>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <p class="text-muted mb-2">Total Transaksi</p>
                                    <h4 class="text-primary">{{ $user->penjualan->count() }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <p class="text-muted mb-2">Total Penjualan</p>
                                    <h4 class="text-success">Rp {{ number_format($user->penjualan->sum('total'), 0, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Transactions -->
                    @if($user->penjualan->count() > 0)
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">📋 Transaksi Terbaru (5 Terakhir)</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. Transaksi</th>
                                        <th>Tanggal</th>
                                        <th>Customer</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->penjualan->latest()->take(5) as $penjualan)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.penjualan.show', $penjualan->id) }}" class="text-decoration-none">
                                                {{ $penjualan->no_transaksi }}
                                            </a>
                                        </td>
                                        <td>{{ $penjualan->created_at->format('d M Y H:i') }}</td>
                                        <td>{{ $penjualan->customer }}</td>
                                        <td class="text-end fw-bold">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @else
                    <div class="alert alert-info mb-4">
                        <i class="bi bi-info-circle"></i> Belum ada transaksi
                    </div>
                    @endif
                    @endif

                    <!-- Activity Logs -->
                    @if($user->activityLogs->count() > 0)
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">📝 Aktivitas Terbaru (5 Terakhir)</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Aksi</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->activityLogs->latest()->take(5) as $log)
                                    <tr>
                                        <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $log->action }}</span>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $log->details }}</small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="card-footer bg-light">
                    <div class="d-flex gap-2 justify-content-between">
                        <div>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                        </div>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus user ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
