<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Penjualan</title>
    <style>
        body {
            font-family: monospace;
            margin: 0;
            padding: 20px;
            width: 100%;
            max-width: 300px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
        }
        .line {
            border-bottom: 1px dashed #000;
            margin: 10px 0;
        }
        .info {
            font-size: 12px;
            margin-bottom: 10px;
        }
        .items {
            font-size: 12px;
            margin-bottom: 10px;
        }
        .item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .item-name {
            flex: 1;
        }
        .item-qty {
            width: 30px;
            text-align: center;
        }
        .item-price {
            width: 70px;
            text-align: right;
        }
        .total {
            font-size: 14px;
            font-weight: bold;
            text-align: right;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            font-size: 11px;
            margin-top: 20px;
            color: #666;
        }
        @media print {
            body {
                width: 80mm;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>APOTEK</h1>
        <p>Struk Pembelian</p>
    </div>

    <div class="line"></div>

    <div class="info">
        <p>No. Transaksi: {{ $penjualan->no_transaksi }}</p>
        <p>Tanggal: {{ $penjualan->tanggal->format('d-m-Y H:i:s') }}</p>
        <p>Kasir: {{ $penjualan->user->name }}</p>
        @if($penjualan->customer)
            <p>Customer: {{ $penjualan->customer }}</p>
        @endif
    </div>

    <div class="line"></div>

    <div class="items">
        @foreach($penjualan->details as $detail)
            <div class="item">
                <div class="item-name">
                    @if($detail->obat)
                        {{ 
                            strlen($detail->obat->nama) > 20 ? substr($detail->obat->nama, 0, 20) . '...' : $detail->obat->nama
                        }}
                    @else
                        <span class="text-danger">[Obat Dihapus]</span>
                    @endif
                </div>
                <div class="item-qty">{{ $detail->qty }}x</div>
                <div class="item-price">{{ number_format($detail->subtotal, 0, ',', '.') }}</div>
            </div>
        @endforeach
    </div>

    <div class="line"></div>

    <div class="total">
        TOTAL: Rp {{ number_format($penjualan->total, 0, ',', '.') }}
    </div>

    <div class="line"></div>

    <div class="footer">
        <p>Terima Kasih</p>
        <p>{{ date('d-m-Y H:i:s') }}</p>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>
