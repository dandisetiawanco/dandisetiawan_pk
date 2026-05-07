<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function exportPdf()
    {
        $karyawan = Karyawan::all();
        $pdf = Pdf::loadView('laporan.pdf', compact('karyawan'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('laporan-karyawan.pdf');
    }
}
