<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size:12px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #ddd; padding:6px; }
        th { background:#f5f5f5; }
        .right { text-align:right; }
    </style>
</head>
<body>
    <h3>Laporan Penjualan</h3>
    <table>
        <thead>
            <tr>
                <th>No. Transaksi</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
        @foreach($penjualan as $item)
            <tr>
                <td>{{ $item->no_transaksi }}</td>
                <td>{{ \\Carbon\\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                <td>{{ optional($item->user)->name ?? '-' }}</td>
                <td class="right">Rp {{ number_format($item->total,0,',','.') }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="right"><strong>Total:</strong></td>
                <td class="right"><strong>Rp {{ number_format($total ?? $penjualan->sum('total'),0,',','.') }}</strong></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>