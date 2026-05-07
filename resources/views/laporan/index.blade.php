@extends('layouts.app')

@section('title', 'Laporan Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-file-earmark-text"></i> Laporan Karyawan</h4>
    <a href="{{ route('laporan.pdf') }}" class="btn btn-danger" target="_blank">
        <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
    </a>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-table"></i> Data Seluruh Karyawan
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="60" class="text-center">No</th>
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
                <tfoot id="tableFoot" class="d-none">
                    <tr class="table-light fw-bold">
                        <td colspan="3" class="text-end">Total Gaji:</td>
                        <td id="totalGaji">-</td>
                    </tr>
                </tfoot>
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

        const tbody = document.getElementById('tableBody');
        const tfoot = document.getElementById('tableFoot');

        if (result.status && result.data.length > 0) {
            let totalGaji = 0;

            tbody.innerHTML = result.data.map((k, i) => {
                totalGaji += parseFloat(k.Gaji);
                return `
                    <tr>
                        <td class="text-center">${i + 1}</td>
                        <td>${k.Nama}</td>
                        <td>${formatDate(k.Tgl_Lahir)}</td>
                        <td>${formatCurrency(k.Gaji)}</td>
                    </tr>
                `;
            }).join('');

            document.getElementById('totalGaji').textContent = formatCurrency(totalGaji);
            tfoot.classList.remove('d-none');
        } else {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">Belum ada data karyawan</td></tr>';
        }
    });
</script>
@endpush
