@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-speedometer2"></i> Dashboard</h4>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                    <i class="bi bi-people-fill text-primary" style="font-size: 28px;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Karyawan</h6>
                    <h3 class="fw-bold mb-0" id="totalKaryawan">-</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                    <i class="bi bi-cash-stack text-success" style="font-size: 28px;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Gaji</h6>
                    <h5 class="fw-bold mb-0" id="totalGaji">-</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3">
                    <i class="bi bi-calculator text-info" style="font-size: 28px;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Rata-rata Gaji</h6>
                    <h5 class="fw-bold mb-0" id="rataGaji">-</h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history"></i> Data Karyawan Terbaru</span>
        <a href="{{ route('karyawan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Tanggal Lahir</th>
                        <th>Gaji</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            <div class="spinner-border text-primary" role="status"></div>
                            <p class="mt-2 mb-0 text-muted">Memuat data...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', async function() {
        const result = await apiRequest('/karyawan');

        if (!result) return;

        if (result.status) {
            const data = result.data;

            document.getElementById('totalKaryawan').textContent = data.length;

            const totalGaji = data.reduce((sum, k) => sum + parseFloat(k.Gaji), 0);
            document.getElementById('totalGaji').textContent = formatCurrency(totalGaji);

            const rataGaji = data.length > 0 ? totalGaji / data.length : 0;
            document.getElementById('rataGaji').textContent = formatCurrency(rataGaji);

            const tbody = document.getElementById('tableBody');
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">Belum ada data karyawan</td></tr>';
                return;
            }

            const recent = data.slice(-5).reverse();
            tbody.innerHTML = recent.map((k, i) => `
                <tr>
                    <td>${i + 1}</td>
                    <td><strong>${k.Nama}</strong></td>
                    <td>${formatDate(k.Tgl_Lahir)}</td>
                    <td>${formatCurrency(k.Gaji)}</td>
                </tr>
            `).join('');
        }
    });
</script>
@endpush
