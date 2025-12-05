@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Backup Database</h1>
        <form method="POST" action="{{ route('admin.backup.store') }}" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success">
                <i class="fas fa-download"></i> Buat Backup
            </button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Daftar Backup</h5>
        </div>
        <div class="card-body">
            @if(count($backups) > 0)
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>File</th>
                            <th>Ukuran</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($backups as $backup)
                            <tr>
                                <td>{{ $backup['name'] }}</td>
                                <td>{{ number_format($backup['size'] / 1024 / 1024, 2) }} MB</td>
                                <td>{{ date('d-m-Y H:i:s', $backup['date']) }}</td>
                                <td>
                                    <a href="{{ route('admin.backup.download', $backup['name']) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                    <form method="POST" action="{{ route('admin.backup.destroy', $backup['name']) }}" class="d-inline" onclick="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-warning" onclick="confirmRestore('{{ $backup['name'] }}')">
                                        <i class="fas fa-undo"></i> Restore
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-info">Belum ada backup. Silakan buat backup terlebih dahulu.</div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Confirm Restore -->
<div class="modal fade" id="restoreModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Restore</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <strong>Perhatian!</strong> Proses restore akan mengganti semua data database dengan data dari backup. Pastikan Anda sudah membuat backup terbaru sebelumnya.
                </div>
                <form id="restoreForm" method="POST">
                    @csrf
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="confirmRestore" required>
                        <label class="form-check-label" for="confirmRestore">
                            Saya memahami dan setuju untuk melanjutkan proses restore
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" onclick="submitRestore()">Restore Database</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let selectedBackup = null;

function confirmRestore(filename) {
    selectedBackup = filename;
    const modal = new bootstrap.Modal(document.getElementById('restoreModal'));
    modal.show();
}

function submitRestore() {
    if (!document.getElementById('confirmRestore').checked) {
        alert('Silakan setujui pernyataan untuk melanjutkan');
        return;
    }

    const form = document.getElementById('restoreForm');
    form.method = 'POST';
    form.action = `/admin/backup/${selectedBackup}/restore`;
    form.submit();
}
</script>
@endpush
@endsection
