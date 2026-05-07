@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-pencil-square"></i> Edit Karyawan</h4>
    <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div id="alertMessage" class="d-none"></div>

        <div id="loadingState" class="text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 text-muted">Memuat data...</p>
        </div>

        <form id="formEdit" class="d-none">
            <div class="mb-3">
                <label for="Nama" class="form-label fw-semibold">Nama</label>
                <input type="text" class="form-control" id="Nama" placeholder="Masukkan nama lengkap" required>
                <div class="invalid-feedback" id="errorNama"></div>
            </div>
            <div class="mb-3">
                <label for="Tgl_Lahir" class="form-label fw-semibold">Tanggal Lahir</label>
                <input type="date" class="form-control" id="Tgl_Lahir" required>
                <div class="invalid-feedback" id="errorTglLahir"></div>
            </div>
            <div class="mb-3">
                <label for="Gaji" class="form-label fw-semibold">Gaji</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control" id="Gaji" placeholder="Masukkan gaji" min="0" required>
                </div>
                <div class="invalid-feedback" id="errorGaji"></div>
            </div>
            <hr>
            <button type="submit" class="btn btn-primary" id="btnUpdate">
                <i class="bi bi-check-circle"></i> Perbarui
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const karyawanId = {{ $id }};

    document.addEventListener('DOMContentLoaded', async function() {
        const result = await apiRequest('/karyawan/' + karyawanId);

        if (!result) return;

        if (result.status) {
            document.getElementById('Nama').value = result.data.Nama;
            document.getElementById('Tgl_Lahir').value = result.data.Tgl_Lahir.split('T')[0];
            document.getElementById('Gaji').value = result.data.Gaji;

            document.getElementById('loadingState').classList.add('d-none');
            document.getElementById('formEdit').classList.remove('d-none');
        }
    });

    document.getElementById('formEdit').addEventListener('submit', async function(e) {
        e.preventDefault();

        const btnUpdate = document.getElementById('btnUpdate');
        const alertMessage = document.getElementById('alertMessage');

        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        alertMessage.classList.add('d-none');

        btnUpdate.disabled = true;
        btnUpdate.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memperbarui...';

        const data = {
            Nama: document.getElementById('Nama').value,
            Tgl_Lahir: document.getElementById('Tgl_Lahir').value,
            Gaji: parseFloat(document.getElementById('Gaji').value),
        };

        const result = await apiRequest('/karyawan/' + karyawanId, 'PUT', data);

        if (!result) return;

        if (result.status) {
            alertMessage.className = 'alert alert-success';
            alertMessage.textContent = result.message;
            alertMessage.classList.remove('d-none');

            setTimeout(() => {
                window.location.href = '{{ route("karyawan.index") }}';
            }, 1000);
        } else {
            if (result.data) {
                if (result.data.Nama) {
                    document.getElementById('Nama').classList.add('is-invalid');
                    document.getElementById('errorNama').textContent = result.data.Nama[0];
                }
                if (result.data.Tgl_Lahir) {
                    document.getElementById('Tgl_Lahir').classList.add('is-invalid');
                    document.getElementById('errorTglLahir').textContent = result.data.Tgl_Lahir[0];
                }
                if (result.data.Gaji) {
                    document.getElementById('Gaji').classList.add('is-invalid');
                    document.getElementById('errorGaji').textContent = result.data.Gaji[0];
                }
            }
            alertMessage.className = 'alert alert-danger';
            alertMessage.textContent = result.message;
            alertMessage.classList.remove('d-none');
        }

        btnUpdate.disabled = false;
        btnUpdate.innerHTML = '<i class="bi bi-check-circle"></i> Perbarui';
    });
</script>
@endpush
