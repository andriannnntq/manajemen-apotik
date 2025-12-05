@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Dashboard Admin</h1>

    <!-- Statistics Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title text-muted">Penjualan Hari Ini</h5>
                    <h2 class="card-text">Rp {{ number_format($totalPenjualanHariIni, 0, ',', '.') }}</h2>
                    <small class="text-success"><i class="fas fa-arrow-up"></i> {{ $penjualanHariIni }} transaksi</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title text-muted">Penjualan Bulan Ini</h5>
                    <h2 class="card-text">Rp {{ number_format($totalPenjualanBulanIni, 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title text-muted">Total Obat</h5>
                    <h2 class="card-text">{{ $totalObat }}</h2>
                    <small class="text-warning"><i class="fas fa-exclamation-triangle"></i> {{ $obatLowStock }} stok rendah</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title text-muted">Expired</h5>
                    <h2 class="card-text">{{ $obatExpired }}</h2>
                    <small class="text-danger"><i class="fas fa-times"></i> Perlu diperhatikan</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Statistics -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <h3>{{ $totalUser }}</h3>
                    <small>
                        <span class="badge bg-primary">{{ $adminCount }} Admin</span>
                        <span class="badge bg-info">{{ $kasirCount }} Kasir</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Grafik Penjualan 7 Hari Terakhir</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartPenjualan"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Obat Populer</h5>
                </div>
                <div class="card-body">
                    @forelse($obatPopulerHariIni as $item)
                        <div class="mb-2">
                            <div class="d-flex justify-content-between">
                                <span>{{ $item->nama }}</span>
                                <span class="badge bg-primary">{{ $item->qty }}</span>
                            </div>
                            <small class="text-muted">{{ $item->jumlah_terjual }} transaksi</small>
                        </div>
                    @empty
                        <p class="text-muted">Belum ada transaksi hari ini</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const chartPenjualan = document.getElementById('chartPenjualan');
    if (chartPenjualan) {
        new Chart(chartPenjualan, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartDataPenjualan['labels']) !!},
                datasets: [{
                    label: 'Penjualan (Rp)',
                    data: {!! json_encode($chartDataPenjualan['data']) !!},
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.1,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    }
                }
            }
        });
    }
</script>
@endpush
@endsection
