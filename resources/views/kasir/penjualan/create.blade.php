@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1>Buat Penjualan Baru</h1>
        <a href="{{ route('kasir.penjualan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <form method="POST" action="{{ route('kasir.penjualan.store') }}" id="formPenjualan">
        @csrf

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Informasi Transaksi</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">No. Transaksi <span class="text-danger">*</span></label>
                            <input type="text" name="no_transaksi" class="form-control @error('no_transaksi') is-invalid @enderror" 
                                   value="{{ old('no_transaksi', 'TRX-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT)) }}" required readonly>
                            @error('no_transaksi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Customer</label>
                            <input type="text" name="customer" class="form-control @error('customer') is-invalid @enderror" value="{{ old('customer') }}">
                            @error('customer')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Total Penjualan</h5>
                    </div>
                    <div class="card-body">
                        <h3 class="text-primary">Rp <span id="totalAmount">0</span></h3>
                        <small class="text-muted">Item: <span id="itemCount">0</span></small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title">Detail Penjualan</h5>
                <button type="button" class="btn btn-sm btn-info" onclick="tambahItem()">
                    <i class="fas fa-plus"></i> Tambah Item
                </button>
            </div>
            <div class="card-body">
                <table class="table" id="itemTable">
                    <thead class="table-light">
                        <tr>
                            <th>Obat</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="itemList">
                        <!-- Items akan ditambahkan di sini -->
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-check"></i> Simpan Penjualan
            </button>
            <a href="{{ route('kasir.penjualan.index') }}" class="btn btn-secondary btn-lg">Batal</a>
        </div>
    </form>

    <!-- Modal untuk memilih obat -->
    <div class="modal fade" id="obatModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pilih Obat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="searchObat" placeholder="Cari obat...">
                    </div>
                    <div id="obatList" style="max-height: 400px; overflow-y: auto;">
                        @foreach($obat as $item)
                            <div class="card mb-2" onclick="selectObat({{ $item->id }}, '{{ $item->nama }}', {{ $item->harga_jual }}, '{{ $item->stok }}')">
                                <div class="card-body p-2">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <strong>{{ $item->nama }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $item->kode }}</small>
                                        </div>
                                        <div class="text-end">
                                            <div>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</div>
                                            <small>Stok: {{ $item->stok }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="itemCounter" value="0">

@push('scripts')
<script>
let items = [];

function tambahItem() {
    const modal = new bootstrap.Modal(document.getElementById('obatModal'));
    modal.show();
}

function selectObat(obatId, nama, harga, stok) {
    const itemCount = parseInt(document.getElementById('itemCounter').value);
    const newIndex = itemCount + 1;

    const html = `
        <tr id="item-${newIndex}">
            <td>
                <input type="hidden" name="items[${newIndex}][obat_id]" value="${obatId}">
                ${nama}
            </td>
            <td>Rp ${new Intl.NumberFormat('id-ID').format(harga)}</td>
            <td>
                <input type="number" name="items[${newIndex}][qty]" class="form-control" style="width: 80px;" 
                       value="1" min="1" max="${stok}" onchange="updateTotal()">
            </td>
            <td>Rp <span class="subtotal">${new Intl.NumberFormat('id-ID').format(harga * 1)}</span></td>
            <td>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeItem(${newIndex})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `;

    document.getElementById('itemList').innerHTML += html;
    document.getElementById('itemCounter').value = newIndex;

    // Close modal
    bootstrap.Modal.getInstance(document.getElementById('obatModal')).hide();
    
    updateTotal();
}

function removeItem(index) {
    document.getElementById(`item-${index}`).remove();
    updateTotal();
}

function updateTotal() {
    let total = 0;
    let count = 0;

    document.querySelectorAll('input[name*="[qty]"]').forEach((input, idx) => {
        const row = input.closest('tr');
        const harga = parseFloat(row.cells[1].textContent.replace(/[^\d]/g, ''));
        const qty = parseInt(input.value) || 0;
        const subtotal = harga * qty;

        row.querySelector('.subtotal').textContent = new Intl.NumberFormat('id-ID').format(subtotal);
        total += subtotal;
        count++;
    });

    document.getElementById('totalAmount').textContent = new Intl.NumberFormat('id-ID').format(total);
    document.getElementById('itemCount').textContent = count;
}

// Search functionality
document.getElementById('searchObat').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    document.querySelectorAll('#obatList .card').forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// Validate form before submit
document.getElementById('formPenjualan').addEventListener('submit', function(e) {
    if (document.getElementById('itemList').children.length === 0) {
        e.preventDefault();
        alert('Silakan tambahkan minimal 1 item penjualan');
    }
});
</script>
@endpush
@endsection
