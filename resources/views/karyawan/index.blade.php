@extends('layouts.app')

@section('title', 'Daftar Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-people"></i> Daftar Karyawan</h4>
    <a href="{{ route('karyawan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Karyawan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Nama</th>
                        <th>Tanggal Lahir</th>
                        <th>Gaji</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <div class="spinner-border text-primary" role="status"></div>
                            <p class="mt-2 mb-0 text-muted">Memuat data...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus karyawan <strong id="namaHapus"></strong>?</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btnKonfirmasiHapus">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let deleteId = null;
    const modalHapus = new bootstrap.Modal(document.getElementById('modalHapus'));

    async function loadData() {
        const result = await apiRequest('/karyawan');

        if (!result) return;

        const tbody = document.getElementById('tableBody');

        if (result.status && result.data.length > 0) {
            tbody.innerHTML = result.data.map((k, i) => `
                <tr>
                    <td>${i + 1}</td>
                    <td><strong>${k.Nama}</strong></td>
                    <td>${formatDate(k.Tgl_Lahir)}</td>
                    <td>${formatCurrency(k.Gaji)}</td>
                    <td class="text-center">
                        <a href="/karyawan/edit/${k.Id}" class="btn btn-sm btn-warning me-1">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button class="btn btn-sm btn-danger" onclick="konfirmasiHapus(${k.Id}, '${k.Nama}')">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </td>
                </tr>
            `).join('');
        } else {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Belum ada data karyawan</td></tr>';
        }
    }

    function konfirmasiHapus(id, nama) {
        deleteId = id;
        document.getElementById('namaHapus').textContent = nama;
        modalHapus.show();
    }

    document.getElementById('btnKonfirmasiHapus').addEventListener('click', async function() {
        if (!deleteId) return;

        const result = await apiRequest('/karyawan/' + deleteId, 'DELETE');

        if (result && result.status) {
            modalHapus.hide();
            loadData();
        }
    });

    document.addEventListener('DOMContentLoaded', loadData);
</script>
@endpush
