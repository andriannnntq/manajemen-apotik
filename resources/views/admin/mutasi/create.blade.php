@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h1>Buat Mutasi Stok Baru</h1>
        <a href="{{ route('admin.mutasi.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <form method="POST" action="{{ route('admin.mutasi.store') }}" id="formMutasi">
        @csrf

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">No. Mutasi <span class="text-danger">*</span></label>
                            <input type="text" name="no_mutasi" class="form-control @error('no_mutasi') is-invalid @enderror" 
                                   value="{{ old('no_mutasi', 'MUT-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT)) }}" required readonly>
                            @error('no_mutasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Dari Gudang <span class="text-danger">*</span></label>
                            <select name="dari_gudang" class="form-control @error('dari_gudang') is-invalid @enderror" required>
                                <option value="">Pilih Gudang</option>
                                @foreach($gudang as $g)
                                    <option value="{{ $g }}" {{ old('dari_gudang') === $g ? 'selected' : '' }}>{{ $g }}</option>
                                @endforeach
                            </select>
                            @error('dari_gudang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ke Gudang <span class="text-danger">*</span></label>
                            <select name="ke_gudang" class="form-control @error('ke_gudang') is-invalid @enderror" required>
                                <option value="">Pilih Gudang</option>
                                @foreach($gudang as $g)
                                    <option value="{{ $g }}" {{ old('ke_gudang') === $g ? 'selected' : '' }}>{{ $g }}</option>
                                @endforeach
                            </select>
                            @error('ke_gudang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="3">{{ old('keterangan') }}</textarea>
                            @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title">Detail Obat</h5>
                <button type="button" class="btn btn-sm btn-info" onclick="tambahItem()">
                    <i class="fas fa-plus"></i> Tambah Obat
                </button>
            </div>
            <div class="card-body">
                <table class="table" id="itemTable">
                    <thead class="table-light">
                        <tr>
                            <th>Obat</th>
                            <th>Qty</th>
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
                <i class="fas fa-check"></i> Simpan Mutasi
            </button>
            <a href="{{ route('admin.mutasi.index') }}" class="btn btn-secondary btn-lg">Batal</a>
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
                            <div class="card mb-2" onclick="selectObat({{ $item->id }}, '{{ $item->nama }}', '{{ $item->stok }}')">
                                <div class="card-body p-2">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <strong>{{ $item->nama }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $item->kode }}</small>
                                        </div>
                                        <div class="text-end">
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
function tambahItem() {
    const modal = new bootstrap.Modal(document.getElementById('obatModal'));
    modal.show();
}

function selectObat(obatId, nama, stok) {
    const itemCount = parseInt(document.getElementById('itemCounter').value);
    const newIndex = itemCount + 1;

    const html = `
        <tr id="item-${newIndex}">
            <td>
                <input type="hidden" name="items[${newIndex}][obat_id]" value="${obatId}">
                ${nama} (Stok: ${stok})
            </td>
            <td>
                <input type="number" name="items[${newIndex}][qty]" class="form-control" style="width: 100px;" 
                       value="1" min="1" max="${stok}" required>
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeItem(${newIndex})">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `;

    document.getElementById('itemList').innerHTML += html;
    document.getElementById('itemCounter').value = newIndex;
    bootstrap.Modal.getInstance(document.getElementById('obatModal')).hide();
}

function removeItem(index) {
    document.getElementById(`item-${index}`).remove();
}

document.getElementById('searchObat').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    document.querySelectorAll('#obatList .card').forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

document.getElementById('formMutasi').addEventListener('submit', function(e) {
    if (document.getElementById('itemList').children.length === 0) {
        e.preventDefault();
        alert('Silakan tambahkan minimal 1 item mutasi');
    }
});
</script>
@endpush
@endsection
